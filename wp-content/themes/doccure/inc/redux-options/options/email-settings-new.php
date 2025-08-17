<?php

    
    /*** Emails ***/
    Redux::setSection( $opt_name, array(
        'title'      => __( 'Emails', 'doccure' ),
        'icon'       => 'fa fa-envelope',
        'fields'     => array(


            
            array(
                'title'  => __('"From name" in email', 'doccure'),
                'subtitle'  => __('The name from who the email is received, by default it is your site name.', 'doccure'),
                'id'    => 'emails_name',
                'default' =>  get_bloginfo( 'name' ),                
                'type'  => 'text',
            ),

            array(
                'title'  => __('"From" email ', 'doccure'),
                'subtitle'  => __('This will act as the "from" and "reply-to" address. This emails should match your domain address', 'doccure'),
                'id'    => 'emails_from_email',
                'default' =>  get_bloginfo( 'admin_email' ),               
                'type'  => 'text',
            ),
            array(
                'id'            => 'email_logo',
                'title'         => __( 'Logo for emails' , 'doccure' ),
                'subtitle'   => __( 'Set here logo for emails, if nothing is set emails will be using default site logo', 'doccure' ),
                'type'          => 'media',
                'default'       => '',
                'placeholder'   => ''
            ),
            
            array(
                'title' => __('<span style="font-size: 20px;">Registration/Welcome email for new users</span>', 'doccure'),
                
                'type' => 'info',
                'id'   => 'header_welcome',
                'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{user_mail}, {user_name}, {site_name}, {login}</strong>',
            ),
            // array(
            //     'title'      => __('Disable Welcome email to user (enabled by default)', 'doccure'),
            //     'subtitle'      => __('Check this checkbox to disable sending emails to new users', 'doccure'),
            //     'id'        => 'welcome_email_disable',
            //     'type'      => 'checkbox',
            // ), 

            array(
                'title'      => __('Enable Welcome email to user', 'doccure'),
                'subtitle'   => __('Check this checkbox to enable sending forgot password emails', 'doccure'),
                'id'         => 'welcome_email_enabled',
                'type'       => 'checkbox',
            ), 

            array(
                'title'      => __('Welcome Email Subject', 'doccure'),
                'default'      => __('Welcome to {site_name}', 'doccure'),
                'id'        => 'listing_welcome_email_subject',
                'type'      => 'text',
            ),
             array(
                'title'      => __('Welcome Email Content', 'doccure'),
                'default'      => trim(preg_replace('/\t+/', '', "Hi {user_name},<br>
Welcome to our website.<br>
<ul>
<li>Username: {user_name}</li>
<li>Login: {login}</li>
</ul>
<br>
Thank you.
<br>")),
                'id'        => 'listing_welcome_email_content',
                'type'      => 'editor',
            ),   
 array(
                'title'      => __('Instructions for Doctors', 'doccure'),
                'subtitle'   => __('This is only applicable for doctors registration. You can write instructions for doctors if enables admin approval for the doctors', 'doccure'),
                'id'        => 'listing_welcome_email_content_doctor_ins',
                'type'      => 'editor',
                'required' => array('verify_user', '=', 'only_doctor'),
                'default'      => trim(preg_replace('/\t+/', '', "Doctors can log in once approved by the admin. You will receive an email notification when your approval is complete.")),

            ), 

/*----------------*/
           array(
            'title' =>  __('<span style="font-size: 20px;">Doctors Approved </span>', 'doccure'),
            'type' => 'info',
            'id'   => 'doctors_approved_email',
            'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{user_name},{login},{site_name}</strong>',
            'required' => array('verify_user', '=', 'only_doctor'),
        ), 


        array(
            'title'      => __('Enable Approved email to doctors', 'doccure'),
            'subtitle'   => __('Check this checkbox to enable approved forgot password emails', 'doccure'),
            'id'         => 'welcome_email_enabled_doctors_approved',
            'type'       => 'checkbox',
        ), 

        array(
            'title'      => __('Email Subject', 'doccure'),
            'default'      => __('Welcome to {site_name}', 'doccure'),
            'id'        => 'listing_welcome_email_subject_doctors_approved',
            'type'      => 'text',
        ),


        array(
            'title'      => __('Approved for Doctors', 'doccure'),
            'subtitle'   => __('This is only applicable for doctors registration. You can write instructions for doctors if enables admin approval for the doctors', 'doccure'),
            'id'        => 'listing_welcome_email_content_doctor_approval_only',
            'type'      => 'editor',
            'required' => array('verify_user', '=', 'only_doctor'),
            'default'      => trim(preg_replace('/\t+/', '', "Your account has been successfully confirmed by the admin. You can now log in and access all available features. If you have any questions or need further assistance, please feel free to contact support")),

        ), 
 /*----------------*/

 array(
    'title'      => __('Enable Reject email to doctors', 'doccure'),
    'subtitle'   => __('Check this checkbox to enable approved forgot password emails', 'doccure'),
    'id'         => 'welcome_email_enabled_doctors_reject',
    'type'       => 'checkbox',
), 

array(
    'title'      => __('Reject Subject', 'doccure'),
    'default'      => __('Welcome to {site_name}', 'doccure'),
    'id'        => 'listing_welcome_email_subject_doctors_reject',
    'type'      => 'text',
),

        array(
            'title' =>  __('<span style="font-size: 20px;">Doctors Reject </span>', 'doccure'),
            'type' => 'info',
            'id'   => 'doctors_reject_email',
            'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{user_name},{login},{site_name}</strong>',
            'required' => array('verify_user', '=', 'only_doctor'),
        ), 


        array(
            'title'      => __('Rejection for Doctors', 'doccure'),
            'subtitle'   => __('This is only applicable for doctors registration. You can write instructions for doctors if enables admin approval for the doctors', 'doccure'),
            'id'        => 'listing_welcome_email_content_doctor_reject',
            'type'      => 'editor',
            'required' => array('verify_user', '=', 'only_doctor'),
            'default'      => trim(preg_replace('/\t+/', '', "We regret to inform you that your account application has been reviewed but was not approved by the admin.")),

        ), 
  /*----------------*/

  array(
    'title'      => __('Enable Send Email to Doctor doctors', 'doccure'),
    'subtitle'   => __('Check this checkbox to enable approved forgot password emails', 'doccure'),
    'id'         => 'welcome_email_enabled_doctors_sendmail',
    'type'       => 'checkbox',
), 

array(
    'title'      => __('Email Subject', 'doccure'),
    'default'      => __('Welcome to {site_name}', 'doccure'),
    'id'        => 'listing_welcome_email_subject_doctors_sendmail',
    'type'      => 'text',
),

  array(
    'title' =>  __('<span style="font-size: 20px;">Send Email to Doctor </span>', 'doccure'),
    'type' => 'info',
    'id'   => 'doctors_send_email',
    'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{user_name},{login},{site_name}</strong>',
    'required' => array('verify_user', '=', 'only_doctor'),
), 


array(
    'title'      => __('Send Email Doctor', 'doccure'),
    'subtitle'   => __('This is only applicable for doctors registration. You can write instructions for doctors if enables admin approval for the doctors', 'doccure'),
    'id'        => 'listing_welcome_email_content_doctor_send_email',
    'type'      => 'editor',
    'required' => array('verify_user', '=', 'only_doctor'),
    'default'      => trim(preg_replace('/\t+/', '', "We are pleased to inform you that your account has been successfully approved. You can now log in to your dashboard and access all available features.")),

), 
 /*----------------*/
array(
    'title' =>  __('<span style="font-size: 20px;">Forgot Password Notification Email</span>', 'doccure'),
    'type' => 'info',
    'id'   => 'forgot_password',
    'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{user_name}, {reset_link}</strong>',

), 
array(
    'title'      => __('Enable Forgot Password Notification Email', 'doccure'),
    'subtitle'   => __('Check this checkbox to enable sending forgot password emails', 'doccure'),
    'id'         => 'forgot_password_email_enabled',
    'type'       => 'checkbox',
), 
array(
    'title'      => __('Forgot Password Notification Email Subject', 'doccure'),
    'default'    => __('Password Reset Request', 'doccure'),
    'id'         => 'forgot_password_email_subject',
    'type'       => 'text',
),
    array(
        'title'      => __('Forgot Password Notification Email Content', 'doccure'),
        'default'    => trim(preg_replace('/\t+/', '', "<p>Hi {user_name},</p>
<p>We received a request to reset your password. If you requested this change, please click the link below to reset your password:</p>
 
 <div class='button'>
<a href='{reset_link}'>Reset Password</a><br>
</div>
 
<p>If you did not request a password reset, please ignore this email.</p>
 
<p>Thank you.</p>
 ")),
        'id'         => 'forgot_password_email_content',
        'type'       => 'editor',
    ),
 

  
  /*----------------*/

    array(
        'title' => __('<span style="font-size: 20px;">New Booking Notification Email For Doctor</span>', 'doccure'),
        'type' => 'info',
        'id'   => 'new_order_notification',
        'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{doctor_name},{patient_name},{appointment_date},{appointment_time},{consultant_fee},{total_price},{description},{booking_details}</strong>',
    ), 
    array(
        'title'      => __('Enable New Booking Notification Email', 'doccure'),
        'subtitle'   => __('Check this checkbox to enable sending new order emails', 'doccure'),
        'id'         => 'new_order_email_enabled',
        'type'       => 'checkbox',
    ), 
    array(
        'title'      => __('New Booking Notification Email Subject', 'doccure'),
        'default'    => __('Your Booking Confirmation', 'doccure'),
        'id'         => 'new_order_email_subject',
        'type'       => 'text',
    ),
    array(
        'title'      => __('New Booking Notification Email Content', 'doccure'),
        'default'    => trim(preg_replace('/\t+/', '', "<p>Hi {doctor_name},</p>

<p>{patient_name} is request you for appoinment in hospital {doctor_name} on date  {appointment_date} at {appointment_time} </p>

{booking_details}
>")),
        'id'         => 'new_order_email_content',
        'type'       => 'editor',
    ),

  /*----------------*/
  array(
    'title' => __('<span style="font-size: 20px;">New Booking Notification Email For Patient</span>', 'doccure'),
    'type' => 'info',
    'id'   => 'new_order_notification_patient',
    'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{doctor_name},{patient_name},{appointment_date},{appointment_time},{consultant_fee},{total_price},{description},{booking_details}</strong>',   ), 
array(
    'title'      => __('Enable New Booking Notification Email', 'doccure'),
    'subtitle'   => __('Check this checkbox to enable sending new order emails', 'doccure'),
    'id'         => 'new_order_email_enabled_patient',
    'type'       => 'checkbox',
), 
array(
    'title'      => __('New Booking Notification Email Subject For', 'doccure'),
    'default'    => __('Your Booking Confirmation', 'doccure'),
    'id'         => 'new_order_email_subject_patient',
    'type'       => 'text',
),
array(
    'title'      => __('New Booking Notification Email Content', 'doccure'),
    'default'    => trim(preg_replace('/\t+/', '', "<p>Hi {patient_name},</p>

<p>Thank you for your booking! We are excited to fulfill it. Here are the details of your booking:</p>

{booking_details}

<p>You can view your booking and track its status by logging into your account.</p>

<p>If you have any questions, feel free to contact us.</p>

<p>Thank you for shopping with us!</p>")),
    'id'         => 'new_order_email_content_patient',
    'type'       => 'editor',
),



  /*----------------*/
  array(
    'title' => __('<span style="font-size: 20px;">Approved Notifications</span>', 'doccure'),
    'type' => 'info',
    'id'   => 'new_order_notification_approve',
    'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{doctor_name},{patient_name},{appointment_date},{appointment_time},{consultant_fee},{total_price},{booking_details}</strong>',   ), 
array(
    'title'      => __('Enable Approved Notification Email', 'doccure'),
    'subtitle'   => __('Check this checkbox to enable sending new order emails', 'doccure'),
    'id'         => 'new_order_email_enabled_approve',
    'type'       => 'checkbox',
), 
array(
    'title'      => __('Approved Notification Email Subject For', 'doccure'),
    'default'    => __('Your Approved Confirmation', 'doccure'),
    'id'         => 'new_order_email_subject_approve',
    'type'       => 'text',
),
array(
    'title'      => __('Approved Notification Email Content', 'doccure'),
    'default'    => trim(preg_replace('/\t+/', '', "<p>Hi {patient_name},</p>

<p>{doctor_name} is approved to your appoinment on date {appointment_date} at {appointment_time}</p>

{booking_details}
")),
    'id'         => 'new_order_email_content_approve',
    'type'       => 'editor',
),
   

/*----------------*/
array(
    'title' => __('<span style="font-size: 20px;">Cancelled Notifications</span>', 'doccure'),
    'type' => 'info',
    'id'   => 'new_order_notification_cancel',
    'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{doctor_name},{patient_name},{appointment_date},{appointment_time},{consultant_fee},{total_price},{booking_details}</strong>',   ), 
array(
    'title'      => __('Enable Cancelled Notification Email', 'doccure'),
    'subtitle'   => __('Check this checkbox to enable sending new order emails', 'doccure'),
    'id'         => 'new_order_email_enabled_cancel',
    'type'       => 'checkbox',
), 
array(
    'title'      => __('Cancelled Notification Email Subject For', 'doccure'),
    'default'    => __('Your Cancelled Confirmation', 'doccure'),
    'id'         => 'new_order_email_subject_cancel',
    'type'       => 'text',
),
array(
    'title'      => __('Cancelled Notification Email Content', 'doccure'),
    'default'    => trim(preg_replace('/\t+/', '', "<p>Hi {patient_name},</p>

<p>{doctor_name} is cancelled to your appoinment with {doctor_name} on date {appointment_date} at {appointment_time}</p>

{booking_details}
")),
    'id'         => 'new_order_email_content_cancel',
    'type'       => 'editor',
),



/*----------------*/
array(
    'title' => __('<span style="font-size: 20px;">Reschedule Notifications By Doctor</span>', 'doccure'),
    'type' => 'info',
    'id'   => 'new_order_notification_redoc',
    'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{doctor_name},{patient_name},{appointment_date},{appointment_time},{consultant_fee},{total_price},{booking_details}</strong>',   ), 
array(
    'title'      => __('Enable Reschedule Notification Email', 'doccure'),
    'subtitle'   => __('Check this checkbox to enable sending new order emails', 'doccure'),
    'id'         => 'new_order_email_enabled_redoc',
    'type'       => 'checkbox',
), 
array(
    'title'      => __('Reschedule Notification Email Subject For', 'doccure'),
    'default'    => __('Your Reschedule Confirmation', 'doccure'),
    'id'         => 'new_order_email_subject_redoc',
    'type'       => 'text',
),
array(
    'title'      => __('Reschedule Notification Email Content', 'doccure'),
    'default'    => trim(preg_replace('/\t+/', '', "<p>Hi {patient_name},</p>

<p>{doctor_name} is Reschedule to booking appoinment on date {appointment_date} at {appointment_time}</p>

{booking_details}
")),
    'id'         => 'new_order_email_content_redoc',
    'type'       => 'editor',
),


/*----------------*/
array(
    'title' => __('<span style="font-size: 20px;">Reschedule Notifications By Patient</span>', 'doccure'),
    'type' => 'info',
    'id'   => 'new_order_notification_repat',
    'desc' => ''.__('Available tags are: ', 'doccure').'<strong>{doctor_name},{patient_name},{appointment_date},{appointment_time},{consultant_fee},{total_price},{booking_details}</strong>',   ), 
array(
    'title'      => __('Enable Reschedule Notification Email', 'doccure'),
    'subtitle'   => __('Check this checkbox to enable sending new order emails', 'doccure'),
    'id'         => 'new_order_email_enabled_repat',
    'type'       => 'checkbox',
), 
array(
    'title'      => __('Reschedule Notification Email Subject For', 'doccure'),
    'default'    => __('Your Reschedule Confirmation', 'doccure'),
    'id'         => 'new_order_email_subject_repat',
    'type'       => 'text',
),
array(
    'title'      => __('Reschedule Notification Email Content', 'doccure'),
    'default'    => trim(preg_replace('/\t+/', '', "<p>Hi {doctor_name},</p>

<p>{patient_name} is Reschedule to booking appoinment on date {appointment_date} at {appointment_time}</p>

{booking_details}
")),
    'id'         => 'new_order_email_content_repat',
    'type'       => 'editor',
),

)
) );
 /*----------------*/