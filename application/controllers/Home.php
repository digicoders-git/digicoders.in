<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();

		// Load session ONLY on form submission (POST request)
		// Normal public browsing / page views execute with ZERO session overhead!
		if ($this->input->server('REQUEST_METHOD') === 'POST') {
			$this->load->library('session');
		}

		// Optimized Footer Nav Cache (Drops 30+ queries down to 0)
		$cache_file = APPPATH . 'cache/footer_nav_cache.json';
		$cache_ttl = 86400; // 24 hours
		$nav_data = null;
		if (file_exists($cache_file) && (time() - filemtime($cache_file) < $cache_ttl)) {
			$raw = @file_get_contents($cache_file);
			if (!empty($raw)) {
				$nav_data = json_decode($raw);
			}
		}

		if (!$nav_data || empty($nav_data->states)) {
			$this->load->model('Service_model');
			// 1 single efficient grouped query for all states & cities
			$rows = $this->db
				->select('state_name, city_name')
				->where('state_name IS NOT NULL', null, false)
				->where("state_name != ''", null, false)
				->where('city_name IS NOT NULL', null, false)
				->where("city_name != ''", null, false)
				->group_by(array('state_name', 'city_name'))
				->order_by('state_name', 'ASC')
				->order_by('city_name', 'ASC')
				->get('seo_pages')
				->result();

			$state_map = array();
			foreach ($rows as $row) {
				if (!isset($state_map[$row->state_name])) {
					$st = new stdClass();
					$st->state_name = $row->state_name;
					$st->cities = array();
					$state_map[$row->state_name] = $st;
				}
				$c = new stdClass();
				$c->city_name = $row->city_name;
				$state_map[$row->state_name]->cities[] = $c;
			}
			$states = array_values($state_map);

			$services = $this->Service_model->getServices();

			$allservice = $this->db
				->select('service_name, url_slug')
				->where('status', 'true')
				->group_by('service_name')
				->get('seo_pages')
				->result();

			$nav_data = (object) array(
				'states' => $states,
				'services' => $services,
				'allservice' => $allservice
			);
			@file_put_contents($cache_file, json_encode($nav_data));
		} else {
			$states = $nav_data->states;
			$services = $nav_data->services;
			$allservice = $nav_data->allservice;
		}

		// Footers & Global Variables
		$this->load->vars(array(
			'states' => $states,
			'services' => $services,
			'allservice' => $allservice
		));

		date_default_timezone_set("Asia/Kolkata");



		$this->data = array(
			"app_name" => "Software Development | Website Development | Mobile Application Development | Digital Marketing | Summer Training | Internship | Apprenticeship",
			"date" => date('Y-m-d'),
			"time" => date('h:i:s A'),
			"mobile_no" => "9198483820",
			"telephone_no" => "0522-4235604",
			"email" => "info@digicoders.in"
		);
	}


	public function Test()
	{
		// $res = $this->db->get('blog')->result();

		$res = $this->db->query("select * from productcost")->result();

		echo "<pre>";
		print_r($res);
		die();
	}
	public function BlogsDetails($slug_or_id = NULL)
	{
		if ($slug_or_id === NULL) {
			redirect(base_url('blogs'));
			return;
		}

		// Try fetching by url slug first, then fallback to id (published only)
		$blog = $this->db->get_where('blog', array('url' => $slug_or_id, 'status' => 'true'))->row();
		if (!$blog && is_numeric($slug_or_id)) {
			$blog = $this->db->get_where('blog', array('id' => $slug_or_id, 'status' => 'true'))->row();
		}

		if (!$blog) {
			show_404();
			return;
		}

		// Track unique blog view by IP address
		$user_ip = $this->input->ip_address() ?: (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1');
		$check_view = $this->db->get_where('blog_views', array('blog_id' => $blog->id, 'ip_address' => $user_ip))->row();
		if (!$check_view) {
			$this->db->insert('blog_views', array(
				'blog_id' => $blog->id,
				'ip_address' => $user_ip,
				'created_at' => date('Y-m-d H:i:s')
			));
		}

		// Calculate total views ONLY from blog_views table directly
		$blog->views = $this->db->where('blog_id', $blog->id)->count_all_results('blog_views');

		$data['blog'] = $blog;

		// Fetch recent blogs for sticky sidebar (excluding current, published only)
		$recent_blogs = $this->db
			->where('id !=', $blog->id)
			->where('status', 'true')
			->order_by('id', 'DESC')
			->limit(5)
			->get('blog')
			->result();

		if (empty($recent_blogs)) {
			$recent_blogs = $this->db
				->where('status', 'true')
				->order_by('id', 'DESC')
				->limit(5)
				->get('blog')
				->result();
		}

		$data['recent_blogs'] = $recent_blogs;

		$this->load->view('Home/BlogsDetails', $data);
	}




	public function Login()
	{
		$this->load->library('session');
		$this->load->view('Admin/Index');
	}

	public function SubmitForm()
	{

		if ($this->uri->segment(3)) {
			##Call Back Request From
			if ($this->uri->segment(3) == 'callBackReq' && $this->input->is_ajax_request()) {
				$this->form_validation->set_rules('Name', 'Name', 'required|trim');
				$this->form_validation->set_rules('Mobile', 'Mobile', 'required|trim|regex_match[/^[6-9]\d{9}$/]', array(
					'required' => 'Mobile number is required.',
					'regex_match' => 'Please enter a valid 10-digit Mobile Number starting with 9, 8, 7, or 6.'
				));

				if ($this->form_validation->run() == false) {
					$error_msg = strip_tags(validation_errors(' ', ' '));
					echo json_encode(array("status" => "error", "msg" => !empty(trim($error_msg)) ? trim($error_msg) : "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$req_date = trim($this->input->post('Date1') ?? '');
					$timing = trim($this->input->post('Timing') ?? '');
					$data_arr = array(
						"name" => trim($this->input->post('Name')),
						"mobile" => trim($this->input->post('Mobile')),
						"req_date" => !empty($req_date) ? $req_date : date('Y-m-d'),
						"timing" => !empty($timing) ? $timing : 'Anytime',
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					if ($this->db->insert('call_request', $data_arr)) {
						send_form_email('New Call Back Request', $data_arr);
						while (ob_get_level()) { ob_end_clean(); }
						echo json_encode(array("status" => "success", "msg" => "Your Request Saved successfully.", "title" => "Saved", "reload" => "true", "redirect" => 'false'));
					} else {
						while (ob_get_level()) { ob_end_clean(); }
						echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "false", "redirect" => 'false'));
					}

				}
			}
			##contact Us form submit
			if ($this->uri->segment(3) == 'contactForm' && $this->input->is_ajax_request()) {
				$this->form_validation->set_rules('Name', 'Name', 'required');
				$this->form_validation->set_rules('Email', 'Email', 'required');
				$this->form_validation->set_rules('Mobile', 'Mobile', 'required|regex_match[/^[6-9]\d{9}$/]', array(
					'required' => 'Mobile number is required.',
					'regex_match' => 'Please enter a valid 10-digit Mobile Number starting with 9, 8, 7, or 6.'
				));
				$this->form_validation->set_rules('Enquiry', 'Enquiry', 'required');
				$this->form_validation->set_rules('Message', 'Message', 'required');
				$this->form_validation->set_rules('g-recaptcha-response', 'Captcha', 'required');

				if ($this->form_validation->run() == false) {
					$error_msg = strip_tags(validation_errors(' ', ' '));
					echo json_encode(array("status" => "error", "msg" => !empty(trim($error_msg)) ? trim($error_msg) : "Please check the Captcha!", "title" => "Validation Error", "reload" => "false", "redirect" => 'false'));
				} else {
					// Verify Google Captcha
					$recaptchaResponse = $this->input->post('g-recaptcha-response');
					$secretKey = RECAPTCHA_SECRET_KEY;

					$verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $secretKey . '&response=' . $recaptchaResponse);
					$responseData = json_decode($verifyResponse);

					if (!$responseData->success) {
						echo json_encode(array("status" => "error", "msg" => "Robot verification failed!", "title" => "Error", "reload" => "false", "redirect" => 'false'));
						return;
					}

					$data_arr = array(
						"name" => $this->input->post('Name'),
						"email" => $this->input->post('Email'),
						"mobile" => $this->input->post('Mobile'),
						"enquiry" => $this->input->post('Enquiry'),
						"message" => $this->input->post('Message'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);
					if ($this->db->insert('contact', $data_arr)) {
						send_form_email('New Contact Us Enquiry', $data_arr);
						echo json_encode(array("status" => "success", "msg" => "Your Contact Request Saved Successfully!.", "title" => "Saved", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
					}

				}
			}
			##career form Submit Action
			if ($this->uri->segment(3) == 'career' && $this->input->is_ajax_request()) {
				if (get_hiring_status() !== 'open') {
					echo json_encode(array("status" => "error", "msg" => "Currently we are not hiring! Follow our LinkedIn page for future job updates.", "title" => "Hiring Currently Closed", "reload" => "false", "redirect" => 'false'));
					exit;
				}

				$this->form_validation->set_rules('ApplyFor', 'ApplyFor', 'required');
				$this->form_validation->set_rules('Name', 'Name', 'required');
				$this->form_validation->set_rules('Email', 'Email', 'required');
				$this->form_validation->set_rules('Mobile', 'Mobile', 'required|regex_match[/^[6-9]\d{9}$/]', array(
					'required' => 'Mobile number is required.',
					'regex_match' => 'Please enter a valid 10-digit Mobile Number starting with 9, 8, 7, or 6.'
				));
				$this->form_validation->set_rules('Message', 'Message', 'required');
				if (empty($_FILES['UploadFile']['name'])) {
					$this->form_validation->set_rules('UploadFile', 'Resume', 'required');
				}
				if ($this->form_validation->run() == false) {
					$error_msg = strip_tags(validation_errors(' ', ' '));
					echo json_encode(array("status" => "error", "msg" => !empty(trim($error_msg)) ? trim($error_msg) : "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = 'true';
					$upload_error = '';
					$upload_dir = './public/uploads/career/';
					if (!is_dir($upload_dir)) {
						mkdir($upload_dir, 0777, true);
					}
					$ext = pathinfo($_FILES["UploadFile"]["name"], PATHINFO_EXTENSION);
					$clean_name = preg_replace('/[^a-zA-Z0-9_]/', '_', $this->input->post('Name'));
					$filename = $clean_name . "_" . $this->input->post('Mobile') . "_resume" . "." . $ext;
					$config['upload_path'] = $upload_dir;
					$config['allowed_types'] = 'jpg|png|jpeg|pdf';
					$config['max_size'] = 8024; // In KB
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);

					if (!$this->upload->do_upload('UploadFile')) {
						$upload_status = "false";
						$upload_error = strip_tags($this->upload->display_errors());
					} else {
						$upload_status = "true";
					}
					$data_arr = array(
						"name" => $this->input->post('Name'),
						"email" => $this->input->post('Email'),
						"mobile" => $this->input->post('Mobile'),
						"appaly_for" => $this->input->post('ApplyFor'),
						"resume" => $filename,
						"message" => $this->input->post('Message'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);
					if ($upload_status == "true") {
						if ($this->db->insert('career', $data_arr)) {
							send_form_email('New Career Application', $data_arr);
							echo json_encode(array("status" => "success", "msg" => "Career Application Successfully Submitted!", "title" => "Successfully Submitted!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					} else {
						echo json_encode(array("status" => "error", "msg" => (!empty($upload_error) ? $upload_error : "Failed to upload resume file"), "title" => "Upload Error!", "reload" => "false", "redirect" => 'false'));
					}
				}
			}

			##Request Proposal Enquiey From submit
			if ($this->uri->segment(3) == 'proposalReq' && $this->input->is_ajax_request()) {
				$this->form_validation->set_rules('Name', 'Name', 'required');
				$this->form_validation->set_rules('Email', 'Email', 'required');
				$this->form_validation->set_rules('Mobile', 'Mobile', 'required|regex_match[/^[6-9]\d{9}$/]', array(
					'required' => 'Mobile number is required.',
					'regex_match' => 'Please enter a valid 10-digit Mobile Number starting with 9, 8, 7, or 6.'
				));
				$this->form_validation->set_rules('Company', 'Company', 'required');
				$this->form_validation->set_rules('Job', 'Job', 'required');
				$this->form_validation->set_rules('Message', 'Message', 'required');

				if ($this->form_validation->run() == false) {
					$error_msg = strip_tags(validation_errors(' ', ' '));
					echo json_encode(array("status" => "error", "msg" => !empty(trim($error_msg)) ? trim($error_msg) : "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$data_arr = array(
						"name" => $this->input->post('Name'),
						"email" => $this->input->post('Email'),
						"mobile" => $this->input->post('Mobile'),
						"company" => $this->input->post('Company'),
						"job" => $this->input->post('Job'),
						"message" => $this->input->post('Message'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					if ($this->db->insert('proposal_req', $data_arr)) {
						send_form_email('New Proposal Request', $data_arr);
						echo json_encode(array("status" => "success", "msg" => "Proposal Successfully Saved", "title" => "Successfully Saved!", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
					}

				}

			}
			##quick Enquiey From submit
			if ($this->uri->segment(3) == 'quickEnq' && $this->input->is_ajax_request()) {
				$this->form_validation->set_rules('Name', 'Name', 'required');
				$this->form_validation->set_rules('Mobile', 'Mobile', 'required|regex_match[/^[6-9]\d{9}$/]', array(
					'required' => 'Mobile number is required.',
					'regex_match' => 'Please enter a valid 10-digit Mobile Number starting with 9, 8, 7, or 6.'
				));

				if ($this->form_validation->run() == false) {
					$error_msg = strip_tags(validation_errors(' ', ' '));
					echo json_encode(array("status" => "error", "msg" => !empty(trim($error_msg)) ? trim($error_msg) : "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$data_arr = array(
						"name" => $this->input->post('Name'),
						"mobile" => $this->input->post('Mobile'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);
					if ($this->db->insert('quick_enquiry', $data_arr)) {
						send_form_email('New Quick Enquiry', $data_arr);
						echo json_encode(array("status" => "success", "msg" => "Enquiry Successfully Saved", "title" => "Successfully Saved!", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
					}

				}

			}

			## Blog Enquiry Form Submit Action
			if ($this->uri->segment(3) == 'blogEnquiry') {
				$name = trim($this->input->post('Name') ?? '');
				$mobile = trim($this->input->post('Mobile') ?? '');
				$message = trim($this->input->post('Message') ?? '');
				$blog_title_ref = trim($this->input->post('BlogTitle') ?? '') ?: 'Blog Post';
				$blog_url_ref = trim($this->input->post('BlogUrl') ?? '') ?: '';

				if (empty($name) || empty($mobile) || !preg_match('/^[6-9]\d{9}$/', $mobile)) {
					$response = array("status" => "error", "msg" => "Please enter a valid Name and 10-digit Mobile Number starting with 9, 8, 7, or 6.", "title" => "Validation Error", "reload" => "false", "redirect" => "false");
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
					return;
				}

				$user_msg = !empty($message) ? $message : 'No message provided.';
				$full_message = "Blog Title: " . $blog_title_ref . ($blog_url_ref ? "\nBlog URL: " . $blog_url_ref : "") . "\nUser Message: " . $user_msg;

				$data_arr = array(
					"name" => $name,
					"email" => "N/A",
					"mobile" => $mobile,
					"enquiry" => "Blog Enquiry: " . $blog_title_ref,
					"message" => $full_message,
					"type" => "Blog Enquiry",
					"status" => 'true',
					"date" => date('Y-m-d'),
					"time" => date('h:i:s A')
				);

				if ($this->db->insert('contact', $data_arr)) {
					@send_form_email('New Blog Enquiry - ' . $blog_title_ref, $data_arr);
					$response = array("status" => "success", "msg" => "Thank you for your enquiry! Our team will contact you shortly.", "title" => "Enquiry Submitted Successfully!", "reload" => "false", "redirect" => "false");
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
				} else {
					$response = array("status" => "error", "msg" => "Something Went Wrong. Please try again.", "title" => "Error", "reload" => "false", "redirect" => "false");
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
				}
				return;
			}

			## Pharmacy / Medical Store Website Enquiry Form Submit Action (Name & 10-digit Mobile only)
			if ($this->uri->segment(3) == 'pharmacyEnquiry') {
				$name = trim($this->input->post('Name') ?? '');
				$mobile = preg_replace('/\D+/', '', trim($this->input->post('Mobile') ?? ''));

				if (empty($name) || !preg_match('/^[6-9]\d{9}$/', $mobile)) {
					$response = array(
						"status" => "error",
						"msg" => "Please enter your Name and a valid 10-digit Mobile Number starting with 9, 8, 7, or 6.",
						"title" => "Invalid Input",
						"reload" => "false",
						"redirect" => "false"
					);
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
					return;
				}

				$now_date = date('Y-m-d');
				$now_time = date('h:i:s A');

				$data_arr = array(
					"name" => $name,
					"email" => "N/A",
					"mobile" => $mobile,
					"enquiry" => "Pharmacy Website Development",
					"message" => "Medical Store / Pharmacy Website Inquiry (Name: " . $name . ", Mobile: " . $mobile . ")",
					"company" => "",
					"type" => "Pharmacy Enquiry",
					"request_date" => "",
					"timing" => "",
					"status" => 'true',
					"date" => $now_date,
					"time" => $now_time
				);

				$email_data = array(
					"name" => $name,
					"mobile" => $mobile,
					"enquiry" => "Pharmacy Website Development",
					"message" => "New callback/inquiry from Medical Store Website Landing Page",
					"type" => "Pharmacy Enquiry",
					"date" => $now_date,
					"time" => $now_time
				);

				if ($this->db->insert('contact', $data_arr)) {
					send_form_email('New Pharmacy Website Enquiry', $email_data);
					$response = array(
						"status" => "success",
						"msg" => "Thank you! Your inquiry has been received. Our team will call you shortly.",
						"title" => "Inquiry Submitted!",
						"reload" => "false",
						"redirect" => "false"
					);
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
				} else {
					$response = array(
						"status" => "error",
						"msg" => "Unable to save your inquiry right now. Please call or WhatsApp +91 9198483820.",
						"title" => "Error",
						"reload" => "false",
						"redirect" => "false"
					);
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
				}
				return;
			}

			## Product Details Page Enquiry Form Submit Action (Name & 10-digit Mobile only)
			if ($this->uri->segment(3) == 'productEnquiry') {
				$name = trim($this->input->post('Name') ?? '');
				$mobile = preg_replace('/\D+/', '', trim($this->input->post('Mobile') ?? ''));
				$product_name = trim($this->input->post('ProductName') ?? '') ?: 'Software Product';

				if (empty($name) || !preg_match('/^[6-9]\d{9}$/', $mobile)) {
					$response = array(
						"status" => "error",
						"msg" => "Please enter your Name and a valid 10-digit Mobile Number starting with 9, 8, 7, or 6.",
						"title" => "Validation Error",
						"reload" => "false",
						"redirect" => "false"
					);
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
					return;
				}

				$now_date = date('Y-m-d');
				$now_time = date('h:i:s A');

				$data_arr = array(
					"name" => $name,
					"email" => "N/A",
					"mobile" => $mobile,
					"enquiry" => "Product Enquiry: " . $product_name,
					"message" => "Product Inquiry for " . $product_name . " (Name: " . $name . ", Mobile: " . $mobile . ")",
					"company" => "",
					"type" => "Product Enquiry",
					"request_date" => "",
					"timing" => "",
					"status" => 'true',
					"date" => $now_date,
					"time" => $now_time
				);

				$email_data = array(
					"name" => $name,
					"mobile" => $mobile,
					"enquiry" => "Product Enquiry: " . $product_name,
					"message" => "New product demo/quote inquiry from " . $product_name . " page.",
					"type" => "Product Enquiry",
					"date" => $now_date,
					"time" => $now_time
				);

				if ($this->db->insert('contact', $data_arr)) {
					send_form_email('New Product Enquiry - ' . $product_name, $email_data);
					$response = array(
						"status" => "success",
						"msg" => "Thank you! Your inquiry for " . htmlspecialchars($product_name) . " has been submitted. Our team will reach out shortly.",
						"title" => "Inquiry Submitted!",
						"reload" => "false",
						"redirect" => "false"
					);
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
				} else {
					$response = array(
						"status" => "error",
						"msg" => "Something went wrong while saving your inquiry. Please call or WhatsApp us.",
						"title" => "Error",
						"reload" => "false",
						"redirect" => "false"
					);
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
				}
				return;
			}

			## Company Profile Ad Campaign Landing Page Enquiry (Name + 10-digit Mobile)
			if ($this->uri->segment(3) == 'companyProfileEnquiry') {
				$name = trim(strip_tags($this->input->post('Name') ?? ''));
				$mobile = preg_replace('/\D+/', '', trim($this->input->post('Mobile') ?? ''));

				if (empty($name) || !preg_match('/^[6-9]\d{9}$/', $mobile)) {
					$response = array(
						"status" => "error",
						"msg" => "Please enter your Full Name and a valid 10-digit Mobile Number starting with 6, 7, 8, or 9.",
						"title" => "Validation Error"
					);
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
					return;
				}

				$now_date = date('Y-m-d');
				$now_time = date('h:i:s A');

				// Prevent accidental duplicate submission on same date with identical mobile
				$recent_dup = $this->db->where([
					'mobile' => $mobile,
					'type' => 'Company Profile Landing',
					'date' => $now_date
				])->order_by('id', 'desc')->limit(1)->get('contact')->row();

				if ($recent_dup && strtotime($recent_dup->date . ' ' . $recent_dup->time) >= (time() - 120)) {
					$response = array(
						"status" => "success",
						"msg" => "Your enquiry has already been received! Our team will contact you shortly.",
						"title" => "Already Received"
					);
					$this->output->set_content_type('application/json')->set_output(json_encode($response));
					return;
				}

				$data_arr = array(
					"name" => $name,
					"email" => "N/A",
					"mobile" => $mobile,
					"enquiry" => "Quick Inquiry - Company Profile",
					"message" => "Quick Inquiry submitted from Company Profile Landing Page (Name: " . $name . ", Mobile: " . $mobile . ")",
					"company" => "",
					"type" => "Company Profile Landing",
					"request_date" => "",
					"timing" => "",
					"status" => 'true',
					"date" => $now_date,
					"time" => $now_time
				);

				if ($this->db->insert('contact', $data_arr)) {
					@send_form_email('New Quick Inquiry - Company Profile', $data_arr);
					$response = array(
						"status" => "success",
						"msg" => "Thank you, " . htmlspecialchars($name) . "! Your enquiry has been submitted successfully. Our team will call you shortly.",
						"title" => "Enquiry Submitted!"
					);
				} else {
					$response = array(
						"status" => "error",
						"msg" => "Unable to save your enquiry right now. Please call or WhatsApp +91 9198483820.",
						"title" => "Error"
					);
				}
				$this->output->set_content_type('application/json')->set_output(json_encode($response));
				return;
			}

		}
	}
	public function index()
	{
		$data['clientdata'] = $this->db->order_by('id', 'desc')->limit(25)->get('client')->result();
		$data['userdata'] = $this->db->where('status', 'true')->order_by('id', 'desc')->limit(12)->get('projects')->result();
		$index_blogs = $this->db->where('status', 'true')->order_by('id', 'desc')->limit(2)->get('blog')->result();
		if (!empty($index_blogs)) {
			$blog_ids = array_map(function ($b) { return $b->id; }, $index_blogs);
			$views_counts = $this->db
				->select('blog_id, COUNT(*) as total_views')
				->where_in('blog_id', $blog_ids)
				->group_by('blog_id')
				->get('blog_views')
				->result();
			$views_map = array();
			foreach ($views_counts as $vc) {
				$views_map[$vc->blog_id] = (int) $vc->total_views;
			}
			foreach ($index_blogs as &$b) {
				$b->views = isset($views_map[$b->id]) ? $views_map[$b->id] : 0;
			}
		}
		$data['blogdata'] = $index_blogs;
		$data['sliderdata'] = $this->db->order_by('id', 'desc')->get_where('slider', array('status' => 'true'))->result();

		$data['expertdata'] = $this->db->order_by('sequence', 'asc')->get_where('expert', ['status' => 'true'])->result();

		// Fetch Software Products with single batch query for panels (prevents N+1 query loop)
		$softwares = $this->db->order_by('id', 'asc')->get_where('software_products', array('status' => 'Active'))->result();
		if (!empty($softwares)) {
			$sw_ids = array_map(function ($s) { return $s->id; }, $softwares);
			$panels = $this->db->where_in('software_id', $sw_ids)->get('software_panels')->result();
			$panel_map = array();
			foreach ($panels as $p) {
				$panel_map[$p->software_id][] = $p;
			}
			foreach ($softwares as &$sw) {
				$sw->panels = isset($panel_map[$sw->id]) ? $panel_map[$sw->id] : array();
			}
		}
		$data['softwares'] = $softwares;

		$this->load->view('Home/Index', $data);
	}

	public function submitDemoRequest()
	{
		header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
		header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
		if ($this->input->method() === 'options') {
			exit(0);
		}

		while (ob_get_level()) {
			ob_end_clean();
		}
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('mobile', 'Mobile', 'required|regex_match[/^[6-9]\d{9}$/]', array(
			'required' => 'Mobile number is required.',
			'regex_match' => 'Please enter a valid 10-digit Mobile Number starting with 9, 8, 7, or 6.'
		));

		if ($this->form_validation->run() == FALSE) {
			$val_error = strip_tags(validation_errors(' ', ' '));
			$msg = !empty(trim($val_error)) ? trim($val_error) : 'Please fill Name and valid 10-digit Mobile number starting with 9, 8, 7, or 6.';
			echo json_encode(array('status' => 'error', 'message' => $msg, 'msg' => $msg));
			exit;
		}

		$software_id = $this->input->post('software_id');
		$software_name = $this->input->post('software_name');

		if (empty($software_name) && !empty($software_id)) {
			$sw = $this->db->get_where('software_products', array('id' => $software_id))->row();
			if ($sw) {
				$software_name = $sw->title;
			}
		}

		$data = array(
			'software_id' => $software_id,
			'software_name' => $software_name,
			'name' => trim((string) $this->input->post('name')),
			'mobile' => trim((string) $this->input->post('mobile')),
			'email' => trim((string) $this->input->post('email')),
			'message' => trim((string) $this->input->post('message')),
			'created_at' => date('Y-m-d H:i:s')
		);

		if ($this->db->insert('software_demo_requests', $data)) {
			try {
				send_form_email('New Demo Request', $data);
			} catch (Throwable $t) {
				log_message('error', 'Email error in submitDemoRequest: ' . $t->getMessage());
			}
			echo json_encode(array('status' => 'success', 'message' => 'Your demo request has been submitted successfully. Our team will contact you soon!', 'msg' => 'Your demo request has been submitted successfully. Our team will contact you soon!'));
			exit;
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to submit request. Please try again.', 'msg' => 'Failed to submit request. Please try again.'));
			exit;
		}
	}
	public function AboutDigiCoders()
	{
		$this->load->view('Home/AboutDigiCoders');
	}
	public function AboutTheDigiCoders()
	{
		$this->load->view('Home/AboutTheDigiCoders');
	}
	public function AboutDigiCodersTechnologies()
	{
		$this->load->view('Home/AboutDigiCodersTechnologies');
	}
	public function AboutCodersAdda()
	{
		$this->load->view('Home/AboutCodersAdda');
	}
	public function AboutDigitalCoders()
	{
		$this->load->view('Home/AboutDigitalCoders');
	}
	public function Leadership()
	{
		$this->load->view('Home/Leadership');
	}
	public function OurExperts()
	{
		$data['userdata'] = $this->db->order_by('sequence', 'asc')->get_where('expert', ['status' => 'true'])->result();
		$data['interndata'] = $this->db->order_by('sequence', 'asc')->get_where('intern', ['status' => 'true'])->result();
		$this->load->view('Home/OurExperts', $data);
	}
	public function WhyChooseUs()
	{
		$this->load->view('Home/WhyChooseUs');
	}
	public function Our_Products()
	{

		$this->load->view('Home/Our_Products');
	}
	public function OurHistory()
	{
		$this->load->view('Home/OurHistory');
	}
	public function FAQs()
	{
		$this->load->view('Home/FAQs');
	}
	public function Career()
	{
		$data['jobdata'] = $this->db->get_where('jobs', array('status =' => 'true'))->result();
		$this->load->view('Home/Career', $data);
	}
	public function ContactUs()
	{
		$this->load->view('Home/ContactUs');
	}
	public function LucknowBranch()
	{
		$data['userdata'] = $this->db->where('status', 'true')->order_by('id', 'desc')->limit(8)->get('projects')->result();
		$data['expertdata'] = $this->db->order_by('sequence', 'asc')->get_where('expert', ['status' => 'true'])->result();
		$this->load->view('Home/LucknowBranch', $data);
	}
	public function KanpurBranch()
	{
		$data['userdata'] = $this->db->where('status', 'true')->order_by('id', 'desc')->limit(8)->get('projects')->result();
		$this->load->view('Home/KanpurBranch', $data);
	}
	public function GorakhpurBranch()
	{
		$data['userdata'] = $this->db->where('status', 'true')->order_by('id', 'desc')->limit(8)->get('projects')->result();
		$this->load->view('Home/GorakhpurBranch', $data);
	}
	public function QatarBranch()
	{
		$data['userdata'] = $this->db->where('status', 'true')->order_by('id', 'desc')->limit(8)->get('projects')->result();
		$this->load->view('Home/QatarBranch', $data);
	}
	public function ITServices()
	{
		$this->load->view('Home/ITServices');
	}
	public function SoftwareDevelopment()
	{
		$this->load->view('Home/SoftwareDevelopment');
	}
	public function WebsiteDevelopment()
	{
		$this->load->view('Home/WebsiteDevelopment');
	}
	public function PharmacyWebsiteDevelopment()
	{
		$this->load->view('Home/PharmacyWebsiteDevelopment');
	}
	public function MobileApplicationDevelopment()
	{
		$this->load->view('Home/MobileApplicationDevelopment');
	}
	public function DigitalMarketing()
	{
		$this->load->view('Home/DigitalMarketing');
	}
	public function GraphicsDesigning()
	{
		$this->load->view('Home/GraphicsDesigning');
	}
	public function DomainAndHosting()
	{
		$this->load->view('Home/DomainAndHosting');
	}
	public function ERPandCRMDevelopment()
	{
		$this->load->view('Home/ERPandCRMDevelopment');
	}
	public function MaintenanceServices()
	{
		$this->load->view('Home/MaintenanceServices');
	}
	public function OurPortfolio()
	{
		$this->load->view('Home/OurPortfolio');
	}
	public function CompanyProfile()
	{
		$best_projects = [];
		$used_ids = [];
		$used_urls = [];

		// Select 3 Software, 3 Website, and 3 Mobile App real active projects with valid image files
		foreach (['Software', 'Website', 'Mobile App'] as $cat_type) {
			$candidates = $this->db->where('status', 'true')
				->where('type', $cat_type)
				->where("image !=", '')
				->order_by('id', 'desc')
				->limit(12)
				->get('projects')
				->result();

			$picked = 0;
			foreach ($candidates as $cand) {
				if ($picked >= 3) break;
				$img_path = FCPATH . 'public/uploads/projects/' . $cand->image;
				$norm_url = !empty($cand->url) ? rtrim(strtolower(trim($cand->url)), '/') : '';
				if (!empty($norm_url) && in_array($norm_url, $used_urls, true)) {
					continue;
				}
				if (file_exists($img_path)) {
					$best_projects[] = $cand;
					$used_ids[] = $cand->id;
					if (!empty($norm_url)) {
						$used_urls[] = $norm_url;
					}
					$picked++;
				}
			}
		}

		// Top up to 9 if any category had fewer than 3 valid images
		if (count($best_projects) < 9) {
			$needed = 9 - count($best_projects);
			if (!empty($used_ids)) {
				$this->db->where_not_in('id', $used_ids);
			}
			$extra = $this->db->where('status', 'true')
				->where("image !=", '')
				->order_by('id', 'desc')
				->limit(20)
				->get('projects')
				->result();
			foreach ($extra as $cand) {
				if (count($best_projects) >= 9) break;
				if (file_exists(FCPATH . 'public/uploads/projects/' . $cand->image)) {
					$best_projects[] = $cand;
				}
			}
		}

		$data['best_projects'] = array_slice($best_projects, 0, 9);
		$this->load->view('Home/CompanyProfile', $data);
	}
	public function OurProjects()
	{
		$data['userdata'] = $this->db->where('status', 'true')->order_by('id', 'desc')->get('projects')->result();
		$this->load->view('Home/OurProjects', $data);
	}
	public function OurClient()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('client')->result();
		$this->load->view('Home/OurClient', $data);

	}
	public function Products()
	{
		$data['product'] = $this->db->order_by('id', 'asc')->get('productcost')->result();
		$this->load->view('Home/Products', $data);
	}
	public function ProductDetails($slug_or_id = NULL)
	{
		if (empty($slug_or_id)) {
			redirect(base_url('Home/Products'));
			return;
		}

		$all_products = $this->db->order_by('id', 'asc')->get('productcost')->result();
		$product = null;

		// 1. Direct numeric ID match
		if (is_numeric($slug_or_id)) {
			foreach ($all_products as $p) {
				if ((int) $p->id === (int) $slug_or_id) {
					$product = $p;
					break;
				}
			}
		}

		// 2. Slug ending with "-{id}" (e.g. school-management-software-2)
		if (!$product && preg_match('/-(\d+)$/', $slug_or_id, $matches)) {
			$target_id = (int) $matches[1];
			foreach ($all_products as $p) {
				if ((int) $p->id === $target_id) {
					$product = $p;
					break;
				}
			}
		}

		// 3. Fallback: match slugified title
		if (!$product) {
			$target_slug = strtolower(trim($slug_or_id));
			foreach ($all_products as $p) {
				if (url_title(trim($p->title), '-', TRUE) === $target_slug) {
					$product = $p;
					break;
				}
			}
		}

		if (!$product) {
			show_404();
			return;
		}

		$related = array_values(array_filter($all_products, function ($p) use ($product) {
			return (int) $p->id !== (int) $product->id;
		}));

		$data['item'] = $product;
		$data['related_products'] = array_slice($related, 0, 6);
		$this->load->view('Home/ProductDetails', $data);
	}
	public function Cricket_fantasy_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/Cricket_fantasy');
	}
	public function School_management_system_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/schoolsoftware');
	}
	public function HRMS_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/HRMS');
	}
	public function CRM_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/CRM');
	}
	public function ERP_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/ERP');
	}
	public function lead_management_digicoder_in_lucknow()
	{
		$this->load->view('Home/Leadsoftware');
	}
	public function fee_management_digicoder_in_lucknow()
	{
		$this->load->view('Home/feesoftware');
	}
	public function multigame_plateform_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/multigame');
	}
	public function Food_delivery_App_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/Food_delivery');
	}
	public function Taxi_booking_app_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/taxisoftware');
	}
	public function Grocery_delivery_app_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/grocerysoftware');
	}
	public function Ecommerce_website_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/ecommercesoftware');
	}
	public function Online_courses_app_in_digicoder_in_lucknow()
	{
		$this->load->view('Home/coursessoftware');
	}
	public function Packages()
	{
		$this->load->view('Home/Packages');
	}
	public function Blogs()
	{
		// Fetching all published blogs and ordering by ID descending
		$blogs = $this->db->where('status', 'true')->order_by('id', 'desc')->get('blog')->result();
		if (!empty($blogs)) {
			foreach ($blogs as &$b) {
				$b->views = $this->db->where('blog_id', $b->id)->count_all_results('blog_views');
			}
		}
		$data['blogdata'] = $blogs;

		// Loading the Blogs view with the fetched blog data
		$this->load->view('Home/Blogs', $data);
	}
	public function DigiCodersInNews()
	{
		//  $data['newsdata'] = $this->db->order_by('id', 'desc')->get('news')->result();
		$data['newsdata'] = $this->db->get_where('news', array('status =' => 'true'))->result();
		$this->load->view('Home/DigiCodersInNews', $data);
	}
	public function RequestProposal()
	{
		$this->load->view('Home/RequestProposal');
	}
	public function RefundAndCancellation()
	{
		$this->load->view('Home/RefundAndCancellation');
	}
	public function TermsAndConditions()
	{
		$this->load->view('Home/TermsAndConditions');
	}
	public function PrivacyPolicies()
	{
		$this->load->view('Home/PrivacyPolicies');
	}
	public function TermOfPayment()
	{
		$this->load->view('Home/TermOfPayment');
	}
	public function ReturnPolicy()
	{
		$this->load->view('Home/ReturnPolicy');
	}
	public function ShippingPolicy()
	{
		$this->load->view('Home/ShippingPolicy');
	}
	private function _ensure_gallery_tables()
	{
		$this->db->query("CREATE TABLE IF NOT EXISTS `tbl_gallery_categories` (
			`id` int(11) NOT NULL AUTO_INCREMENT,
			`category_name` varchar(255) NOT NULL,
			`slug` varchar(255) NOT NULL,
			`h1_title` varchar(255) DEFAULT NULL,
			`description_text` text DEFAULT NULL,
			`thumbnail` varchar(255) DEFAULT NULL,
			`status` tinyint(1) NOT NULL DEFAULT 1,
			`created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (`id`),
			UNIQUE KEY `slug` (`slug`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

		$this->db->query("CREATE TABLE IF NOT EXISTS `tbl_gallery_items` (
			`id` int(11) NOT NULL AUTO_INCREMENT,
			`category_id` int(11) NOT NULL,
			`media_type` enum('image','video') NOT NULL DEFAULT 'image',
			`media_url` varchar(500) NOT NULL,
			`title` varchar(255) DEFAULT NULL,
			`alt_text` varchar(255) DEFAULT NULL,
			`status` tinyint(1) NOT NULL DEFAULT 1,
			`created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (`id`),
			KEY `category_id` (`category_id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

		// Auto-migrate legacy `gallery` images into "Events" category once
		$events_cat = $this->db->get_where('tbl_gallery_categories', ['slug' => 'events'])->row();
		if (!$events_cat) {
			$this->db->insert('tbl_gallery_categories', [
				'category_name' => 'Events',
				'slug' => 'events',
				'h1_title' => 'Events Gallery',
				'description_text' => 'Memorable moments from DigiCoders events, seminars, and celebrations.',
				'thumbnail' => '',
				'status' => 1
			]);
			$events_cat_id = $this->db->insert_id();
		} else {
			$events_cat_id = $events_cat->id;
		}

		if ($events_cat_id && $this->db->where('category_id', $events_cat_id)->count_all_results('tbl_gallery_items') == 0) {
			$legacy_photos = $this->db->order_by('id', 'desc')->get('gallery')->result();
			if (!empty($legacy_photos)) {
				$batch = [];
				foreach ($legacy_photos as $photo) {
					if (!empty($photo->image)) {
						$batch[] = [
							'category_id' => $events_cat_id,
							'media_type' => 'image',
							'media_url' => 'uploads/gallery/' . $photo->image,
							'title' => 'DigiCoders Event',
							'alt_text' => 'DigiCoders Event Photo',
							'status' => 1
						];
					}
				}
				if (!empty($batch)) {
					$this->db->insert_batch('tbl_gallery_items', $batch);
				}
			}
		}
	}

	public function OurGallery($slug = NULL)
	{
		$this->_ensure_gallery_tables();
		if ($slug === NULL) {
			$data['categories'] = $this->db->where('status', 1)->order_by('id', 'desc')->get('tbl_gallery_categories')->result();
			$this->load->view('Home/GalleryCategories', $data);
			return;
		}

		$category = $this->db->get_where('tbl_gallery_categories', ['slug' => $slug, 'status' => 1])->row();
		if (!$category) {
			show_404();
			return;
		}

		$data['category'] = $category;
		$data['categories'] = $this->db->where('status', 1)->order_by('id', 'desc')->get('tbl_gallery_categories')->result();
		$data['items'] = $this->db->where('category_id', $category->id)->where('status', 1)->order_by('id', 'desc')->get('tbl_gallery_items')->result();
		$this->load->view('Home/Photos', $data);
	}

	public function Gallery($slug = NULL)
	{
		$this->OurGallery($slug);
	}

	public function OurVideo()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('gallery')->result();
		$this->load->view('Home/OurVideo', $data);
	}
	public function Jobs()
	{
		$this->load->view('Home/Jobs');
	}
	public function city_pages($city_slug)
	{
		$city_name = str_replace('-', ' ', $city_slug);

		$pages = $this->db
			->where('city_name', $city_name)
			->where('status', 'true')
			->get('seo_pages')
			->result();

		if (empty($pages)) {
			show_404();
		}

		$data['city_name'] = ucwords($city_name);
		$data['pages'] = $pages;

		$data['webs'] = $this->db
			->where('city_name', $city_name)
			->like('title', 'Web Development')
			->order_by('service_name', 'ASC')
			->get('seo_pages')
			->result();

		$data['mobile_app'] = $this->db
			->where('city_name', $city_name)
			->like('title', 'Mobile App Development')
			->order_by('service_name', 'ASC')
			->get('seo_pages')
			->result();

		$data['ecommerce'] = $this->db
			->where('city_name', $city_name)
			->like('title', 'Ecommerce Website Development')
			->order_by('service_name', 'ASC')
			->get('seo_pages')
			->result();

		$data['software'] = $this->db
			->where('city_name', $city_name)
			->like('title', 'Software Development')
			->order_by('service_name', 'ASC')
			->get('seo_pages')
			->result();
		$data['projects'] = $this->db->where('status', 'true')->order_by('id', 'desc')->limit(9)->get('projects')->result();
		$this->load->view('Home/city_pages', $data);
	}


	public function servicepage($slug = null)
	{
		if (empty($slug)) {
			$this->page_not_found();
			return;
		}

		$page = $this->Service_model->get_page_by_slug($slug);

		if (empty($page)) {
			$this->page_not_found();
			return;
		}

		// 🔥 MAIN FIX (IMPORTANT)
		$data['service_name'] = $page->service_name;
		$data['city_name'] = $page->city_name;
		$data['state_name'] = $page->state_name;

		// 🔹 For dropdown / internal linking
		$data['cities'] = $this->db
			->distinct()
			->select('city_name')
			->where('status', 'true')
			->get('seo_pages')
			->result();

		$data['services'] = $this->db
			->distinct()
			->select('service_name')
			->where('status', 'true')
			->get('seo_pages')
			->result();

		// 🔹 Full page data
		$data['page'] = $page;
		$city_name = $page->city_name;
		$data['webs'] = $this->db
			->where('city_name', $city_name)
			->like('title', 'Web Development')
			->order_by('service_name', 'ASC')
			->get('seo_pages')
			->result();

		$data['mobile_app'] = $this->db
			->where('city_name', $city_name)
			->like('title', 'Mobile App Development')
			->order_by('service_name', 'ASC')
			->get('seo_pages')
			->result();

		$data['ecommerce'] = $this->db
			->where('city_name', $city_name)
			->like('title', 'Ecommerce Website Development')
			->order_by('service_name', 'ASC')
			->get('seo_pages')
			->result();

		$data['software'] = $this->db
			->where('city_name', $city_name)
			->like('title', 'Software Development')
			->order_by('service_name', 'ASC')
			->get('seo_pages')
			->result();
		$data['projects'] = $this->db->where('status', 'true')->order_by('id', 'desc')->limit(9)->get('projects')->result();
		$this->load->view('Home/Service_page', $data);
	}

	public function service($slug)
	{
		// old URL redirect
		if (strpos($slug, 'development') !== false) {
			$clean_slug = explode('-development-', $slug)[0];
			redirect(base_url($clean_slug), '301');
			exit;
		}

		$page = $this->db
			->like('url_slug', $slug, 'after')
			->where('status', 'true')
			->get('seo_pages')
			->row();

		if (!$page) {
			show_404();
		}

		$data['page'] = $page;
		$data['service_name'] = $page->service_name;
		$data['projects'] = $this->db->where('status', 'true')->order_by('id', 'desc')->limit(9)->get('projects')->result();
		$this->load->view('Home/service', $data);
	}

	public function softwareDetails($slug = NULL)
	{
		if ($slug === NULL) {
			show_404();
		}

		$data['software'] = $this->db->get_where('software_products', array('slug' => $slug, 'status' => 'Active'))->row();

		if (!$data['software']) {
			show_404();
		}

		$data['panels'] = $this->db->get_where('software_panels', array('software_id' => $data['software']->id))->result();
		$data['softwares'] = $this->db->get_where('software_products', array('status' => 'Active'))->result();

		$this->load->view('Home/software_details', $data);
	}
	public function submitProjectEnquiry()
	{
		header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
		header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
		if ($this->input->method() === 'options') {
			exit(0);
		}

		while (ob_get_level()) {
			ob_end_clean();
		}
		header('Content-Type: application/json');

		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('mobile', 'Mobile', 'required|regex_match[/^[6-9]\d{9}$/]', array(
			'required' => 'Mobile number is required.',
			'regex_match' => 'Please enter a valid 10-digit Mobile Number starting with 9, 8, 7, or 6.'
		));
		$this->form_validation->set_rules('message', 'Message', 'required');

		if ($this->form_validation->run() == FALSE) {
			echo json_encode(['status' => 'error', 'msg' => strip_tags(validation_errors(' ', ' '))]);
			exit;
		}

		$data = array(
			'project_id' => $this->input->post('project_id'),
			'project_name' => $this->input->post('project_name'),
			'name' => $this->input->post('name'),
			'email' => $this->input->post('email'),
			'mobile' => $this->input->post('mobile'),
			'message' => $this->input->post('message'),
			'add_date' => date('Y-m-d H:i:s'),
			'status' => 'Pending'
		);

		if ($this->db->insert('project_enquiries', $data)) {
			try {
				send_form_email('New Project Enquiry', $data);
			} catch (Throwable $t) {
				log_message('error', 'Email error in submitProjectEnquiry: ' . $t->getMessage());
			}
			echo json_encode(['status' => 'success', 'msg' => 'Your enquiry has been submitted successfully! We will contact you soon.']);
			exit;
		} else {
			echo json_encode(['status' => 'error', 'msg' => 'Failed to submit enquiry. Please try again.']);
			exit;
		}
	}

	public function page_not_found()
	{
		$this->output->set_status_header('404');
		$this->load->view('Home/NotFound');
	}
	
}


