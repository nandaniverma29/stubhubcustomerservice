<?php

class Home extends CI_Controller {

    public function index()
    {
        $this->load->model('Form_model');
        $users=$this->Form_model->all();
        $data = array();
        $data['users'] = $users;
        $this->load->view('admin/header');
        $this->load->view('admin/home',$data);
        $this->load->view('admin/footer');
    }

    public function about()
    {
        $this->load->view('admin/header');
        $this->load->view('admin/about');
        $this->load->view('admin/footer');
    }
    public function dvocacy()
    {
        $this->load->view('admin/header');
        $this->load->view('admin/dvocacy');
        $this->load->view('admin/footer');
    }

    public function help()
    {
        $this->load->view('admin/header');
        $this->load->view('admin/help');
        $this->load->view('admin/footer');
    }

     public function newsletter()
    {
        $this->load->view('admin/header');
        $this->load->view('admin/newsletter');
        $this->load->view('admin/footer');
    }
    public function corporate()
    {
        $this->load->view('admin/header');
        $this->load->view('admin/corporate');
        $this->load->view('admin/footer');
    }
    public function faqs()
    {
        $this->load->view('admin/header');
        $this->load->view('admin/faqs');
        $this->load->view('admin/footer');
    }

    public function concert()
    {
        $this->load->model('Form_model');
        $users=$this->Form_model->all();
        $data = array();
        $data['users'] = $users;
        $this->load->view('admin/header');
        $this->load->view('admin/concert',$data);
        $this->load->view('admin/footer');
    }

    public function sport()
    {
        $this->load->model('Form_model');
        $users=$this->Form_model->all();
        $data = array();
        $data['users'] = $users;
        $this->load->view('admin/header');
        $this->load->view('admin/sport',$data);
        $this->load->view('admin/footer');
    }

    public function theater()
    {
        $this->load->model('Form_model');
        $users=$this->Form_model->all();
        $data = array();
        $data['users'] = $users;
        $this->load->view('admin/header');
        $this->load->view('admin/theater',$data);
        $this->load->view('admin/footer');
    }
    public function event($userId)
    {
        $this->load->model('Form_model');
        $users_2=$this->Form_model->all2($userId);
        $user = $this->Form_model->getUser($userId);
        $data = array();
        $data['user'] = $user;
        $data['users_2']=$users_2;
        $this->load->view('admin/header');
        $this->load->view('admin/event',$data);
        $this->load->view('admin/footer');
    }

    public function cart()
    {
        $this->load->view('admin/header');
        $this->load->view('admin/cart');
        $this->load->view('admin/footer');
    }

    public function book($userId)
    {
        $this->load->model('Form_model');
        $user = $this->Form_model->getUser_2($userId);
        $data = array();
        $data['user'] = $user;
        $this->load->view('admin/header');
        $this->load->view('admin/book',$data);
        $this->load->view('admin/footer');
    }

    public function contact()
    {
        $this->load->view('admin/header');
        $this->load->view('admin/contact');
        $this->load->view('admin/footer');
    }

    public function term()
    {
        $this->load->view('admin/header');
        $this->load->view('admin/term');
        $this->load->view('admin/footer');
    }

    public function privacy()
    {
        $this->load->view('admin/header');
        $this->load->view('admin/privacy');
        $this->load->view('admin/footer');
    }
    public function sendEmail()
	{
		$firstname = $this->input->post('firstName');
        $lastname = $this->input->post('lastName');
        $email = $this->input->post('email');
        $phoneNumber = $this->input->post('phoneNumber');
        $address = $this->input->post('address');
        $city = $this->input->post('city');
        $zipCode = $this->input->post('zipCode');
        $to  = 'nandaniverma930553@gmail.com';
        $subject = 'Booking Details';
        $message = '<table align="center" style="border-collapse: collapse; margin: 0 auto; padding: 0; background-color: #ffffff;" width="600">
            <tbody>
                <tr>
                    <td colspan="2" style="background-color:#d9ebff;">
                        <div style="text-align: center; margin-bottom: 25px; margin-top:25px">
                            <a href="">
                                FasterTick
                            </a>
                        </div>
                    </td>
                </tr>
            </tbody>
            <tbody style="margin-bottom: 40px; padding: 20px; background-color: #f5f5f5; width: 600px; ">
                <tr>
                    <td colspan="2">
                        <div style="width: 500px; margin-left: auto; margin-right: auto; margin-top: 25px;">
                            <p style="margin-bottom: 10px;">First Name : '.$firstname.'</p>
                            <p style="margin-bottom: 10px;">Last Name : '.$lastname.'</p>
                            <p style="margin-bottom: 10px;">Email : '.$email.'</p>
                            <p style="margin-bottom: 10px;">Phone Number : '.$phoneNumber.'</p>
                            <p style="margin-bottom: 10px;">Address : '.$address.'</p>
                            <p style="margin-bottom: 10px;">City : '.$city.'</p>
                            <p style="margin-bottom: 10px;">ZipCode : '.$zipCode.'</p>
                        </div>
                    </td>
                </tr>
            </tbody> 
        </table>';
                    
            // Always set content-type when sending HTML email
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            
            // More headers
            $headers .= 'From: <nandaniverma8740@gmail.com>' . "\r\n";
            // $headers .= 'Cc: info@kapitales.com.au' . "\r\n";
            
            if(mail($to,$subject,$message,$headers))
            {
                echo 1;
            }
            else
            {
                echo 0;
            }
	}
	
	public function testing_web()
	{
	    $this->load->view('admin/header');
	    $this->load->view('admin/upload_img');
	}
	public function img_up()
	{
	    echo 1;
	}

}

?>