 <?php

/**
 * Render header
 *
 * @throws error
 * @author Dreams Technologies<support@dreamstechnologies.com>
 * @return 
 */

if( !function_exists('doccure_pdf')){ 

	
	function doccure_pdf($booknig_id=''){
		global $doccure_options;
		$precription_details	= !empty($doccure_options['precription_details']) ? $doccure_options['precription_details'] : '';
		
 		$logo_image 		= !empty($doccure_options['pdf_logo']) ? $doccure_options['pdf_logo']['url'] : '';
		$prescription_id	= get_post_meta( $booknig_id, '_prescription_id', true );
		$doctor_id			= get_post_meta( $prescription_id, '_doctor_id', true );
		$doctor_profile_id	= !empty($doctor_id) ? doccure_get_linked_profile_id($doctor_id) : '';

		$doctordata 		= get_userdata($doctor_id);
		$doctor_email		= !empty($doctordata->user_email) ? $doctordata->user_email : '';

		$doctor_name		= doccure_full_name($doctor_profile_id);
		$doctor_name		= !empty($doctor_name) ? $doctor_name : '';
		$doctor_location	= !empty($doccure_options['doctor_location']) ? $doccure_options['doctor_location'] : '';
		$web_url			= '';
		
		if(!empty($doctor_location) && $doctor_location === 'hospitals'){
			$hospital_location_id	= get_post_meta( $prescription_id, '_hospital_id',  true);
			$mobile_number			= doccure_get_post_meta( $hospital_location_id,'am_mobile_number' );
			$web_url				= doccure_get_post_meta( $hospital_location_id,'am_web_url' );
			$hospital_id			= !empty($hospital_location_id) ?  doccure_get_linked_profile_id($hospital_location_id,'post') : '';
			$user_details			= !empty($hospital_id) ?  get_userdata($hospital_id) : '';
		}else{
			$hospital_location_id	= get_post_meta( $doctor_profile_id, '_doctor_location',  true);
			$mobile_number			= doccure_get_post_meta( $doctor_profile_id,'am_mobile_number' );
			$user_details			= !empty($doctor_id) ?  get_userdata($doctor_id) : '';
		}

		$email_info				= !empty($user_details->user_email) ? $user_details->user_email : '';
		$prescription_details	= get_post_meta( $prescription_id, '_detail', true );
		$prescription_details	= !empty($prescription_details) ? $prescription_details : array();

		$medicine				= !empty($prescription_details['_medicine']) ? $prescription_details['_medicine'] : array();

		$hospital_location_id	= !empty($hospital_location_id) ? $hospital_location_id : '';
		$location_title			= !empty($hospital_location_id) ? get_the_title($hospital_location_id) : '';

		$address		= get_post_meta( $hospital_location_id , '_address',true );
		$address		= !empty( $address ) ? $address : '';

		$laboratory_tests_obj_list 	= get_the_terms( $prescription_id, 'laboratory_tests' );
		$laboratory_tests_name		= !empty($laboratory_tests_obj_list) ? join(', ', wp_list_pluck($laboratory_tests_obj_list, 'name')) : '';
		
		if( !empty($precription_details) && $precription_details === 'doctor' ){
			$attachment_id 			= get_post_thumbnail_id($doctor_profile_id);
			$image_url 				= !empty( $attachment_id ) ? wp_get_attachment_url( $attachment_id, 'doccure_doctors_type', true ) : '';
			$logo_image				= !empty($image_url) ? wp_make_link_relative($image_url) : $logo_image;
			$logo_image				= get_attached_file($attachment_id);
			
			$location_title			= doccure_get_username($doctor_id);
			$address				= get_post_meta( $doctor_profile_id , '_address',true );
			$address				= !empty( $address ) ? $address : '';
			$registration_number	= doccure_get_post_meta( $doctor_profile_id,'am_registration_number' );

			$web_url				= doccure_get_post_meta( $doctor_profile_id,'am_web_url' );
			$mobile_number			= doccure_get_post_meta( $doctor_profile_id,'am_mobile_number' );
			$user_details			= !empty($doctor_id) ?  get_userdata($doctor_id) : '';
			$email_info				= !empty($user_details->user_email) ? $user_details->user_email : '';
		}else{
			if( !empty($hospital_location_id) && has_post_thumbnail($hospital_location_id) ){
				$attachment_id 			= get_post_thumbnail_id($hospital_location_id);
				$image_url 				= !empty( $attachment_id ) ? wp_get_attachment_url( $attachment_id, 'doccure_doctors_type', true ) : '';
				$logo_image				= !empty($image_url) ? wp_make_link_relative($image_url) : $logo_image;
				$logo_image				= get_attached_file($attachment_id);
			}
		}
		

		$html_new = '<html>
    <head>
        <style>
            /** 
                Set the margins of the page to 0, so the footer and the header
                can be of the full height and width !
             **/
            @page {
                margin: 0cm 0cm;
            }

            /** Define now the real margins of every page in the PDF **/
            body {
                margin-top: 2cm;
                margin-left: 1cm;
                margin-right: 1cm;
                margin-bottom: 1cm;
            }
			body header h2 { margin-top:0px;}

            /** Define the header rules **/
            header {
                position: fixed;
                top: 0cm;
                left: 0cm;
                right: 0cm;
                height: 2cm;

                /** Extra personal styles **/
                background-color: #0e82fd;
                color: white;
                text-align: center;
                line-height: 1.5cm;
            }

            /** Define the footer rules **/
            footer {
                position: fixed; 
                bottom: 0cm; 
                left: 0cm; 
                right: 0cm;
                height: 2cm;

                /** Extra personal styles **/
                background-color: #0e82fd;
                color: white;
                text-align: center;
                line-height: 1.5cm;
            }
        </style>
    </head>
    <body>';
		$html_new	.= '<header><h2>'.esc_html__('Prescription','doccure').'</h2></header>';
		 
       
		$html_new	.= '<main>
 			

				<table style="width:96%;  margin:20px auto 0; table-layout: fixed; ">
					<tr style="text-align:left;">
						<td width="100%">';
 							 
			
							if( !empty($location_title) ){
								$html_new	.= '<b>'.$location_title.'</b><br>';
							}
		
							if( !empty($registration_number) ){
								$html_new	.= '<b>'.esc_html__('Doctor Registration ID:','doccure').' '.$registration_number.'</b><br>';
							}
		
							if( !empty($address) ){
								$html_new	.= ''.$address.'<br>';
							}
				
							if( !empty($location) ){
								$html_new	.= ''.$location.'<br>';
							}
				
							if( !empty($mobile_number) ){
								$html_new	.= ''.$mobile_number.'<br>';
							}
				
							if( !empty($email_info) ){
								$html_new	.= ''.is_email($email_info).'<br>';
							}
				
							if( !empty($web_url) ){
								$html_new	.= ''.esc_url($web_url).'';
							}
							
						$html_new	.= '</td>
					</tr>
				</table>';
				$html_new	.='<table style="width:96%; margin:20px auto 0;table-layout: fixed;" >
								<tr style="text-align:left;">';
									if( !empty($prescription_details['_patient_name'])){
										$html_new	.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><b>'.esc_html__('Name:','doccure').'</b>'.$prescription_details['_patient_name'].'</td>';
									}

									if( !empty($prescription_details['_age'])){

										$html_new		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><b>'.esc_html__('Age:','doccure').'</b>'.$prescription_details['_age'].' '.esc_html__('year','doccure').'</td>';

									}
		
					$html_new		.='</tr>';
				
				if( !empty($prescription_details['_gender'])  ){
					$html_new		.='<tr style="text-align:left;">';
						if( !empty($prescription_details['_gender'])){
							$gender_title	= $prescription_details['_gender'] === 'female' ? esc_html__('Female','doccure') : esc_html__('Male','doccure');
							$html_new		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><b>'.esc_html__('Gender:','doccure').'</b>'.$gender_title.'</td>';
						}

						if( !empty($prescription_details['_marital_status'])){
							$term 			= !empty($prescription_details['_marital_status']) ? get_term( $prescription_details['_marital_status'], 'marital_status' ) : '';
							$status_name	= !empty($term->name) ? $term->name : '';
	
							$html_new		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><b>'.esc_html__('Marital status:','doccure').'</b>'.$status_name.'</td>';
	
						}

						

					$html_new		.='</tr>';
				}

				 

		 
				if(   !empty($prescription_details['_phone'])){
					$html_new		.='<tr style="text-align:left;">';
				if( !empty($prescription_details['_phone'])){
					$html_new		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><br><b>'.esc_html__('Phone:','doccure').'</b><br>'.$prescription_details['_phone'].'</td>';

				}
				$html_new		.='</tr>';
			}


				if(   !empty($prescription_details['_address'])){
					$html_new		.='<tr style="text-align:left;">';
				if( !empty($prescription_details['_address'])){
					$html_new		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><br><b>'.esc_html__('Address:','doccure').'</b><br>'.$prescription_details['_address'].'</td>';

				}
				$html_new		.='</tr>';
			}
				if( !empty($prescription_details['_marital_status']) || !empty($prescription_details['_childhood_illness'])){
					$html_new		.='<tr style="text-align:left;"><br>';
					


					if( !empty($prescription_details['_childhood_illness'])){
						$child_illness		= '';
						$counter_illness	= 0;
						$total_illness		= count($prescription_details['_childhood_illness']);
						foreach($prescription_details['_childhood_illness'] as $illness){
							$counter_illness++;
							$term 			= !empty($illness) ? get_term_by('id', $illness, 'childhood_illness') : '';
							$illness_name	= !empty($term->name) ? $term->name : '';
							$child_illness	.= $total_illness > $counter_illness ? $illness_name.',' : $illness_name;
						}

						$html_new		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><br><b>'.esc_html__('Child illness:','doccure').'</b><br>'.esc_html($child_illness).'</td>';

					}

					$html_new		.='</tr>';
				}
				
				if( !empty($prescription_details['_diseases']) || !empty( $prescription_details['_vital_signs'] )){
					$html_new		.='<tr style="text-align:left;">';

					if( !empty($prescription_details['_diseases'])){
						$diseases_name		= '';
						$counter_diseases	= 0;
						$total_diseases		= count($prescription_details['_diseases']);

						foreach($prescription_details['_diseases'] as $diseases){
							$counter_diseases++;
							$term 			= !empty($diseases) ? get_term_by('id', $diseases, 'diseases') : '';
							$dis_name		= !empty($term->name) ? $term->name : '';
							$diseases_name	.= $total_diseases > $counter_diseases ? $dis_name.',' : $dis_name;
						}


						$html_new		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><br><b>'.esc_html__('Diseases:','doccure').'</b><br>'.esc_html($diseases_name).'</td>';

					}


					if( !empty( $prescription_details['_vital_signs'] ) ){

						$counter_sign		= 0;
						$vital_signs_name	= array();
						$total_sign			= count($prescription_details['_vital_signs']);
						foreach($prescription_details['_vital_signs'] as $key => $val ) { 
							$counter_sign++;
							if( !empty($val) ){
								$term 				= !empty($key) ? get_term_by('id', $key, 'vital_signs') : '';
								$sing_val			= !empty($val['value']) ? $val['value'] : '';
								$vital_signs		= !empty($term->name) ? $term->name. '('.$sing_val.')' : '';
								$vital_signs_name[]	.= $vital_signs;

							}
						}

						$html_new		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><br><b>'.esc_html__('Vital signs:','doccure').'</b><br>'.nl2br(implode(',<br>',$vital_signs_name)).'</td>';

					}

					$html_new	.='</tr>';
				}
					
				$html_new	.='</table>';
				
				$html_new	.='<table style="width:96%;  margin:20px auto 0; table-layout: fixed; ">
				<tr style="text-align:left;">
					<td width="100%">';

				if( !empty($prescription_details['_medical_history'] ) ){
					$html_new	.= '<b>'.esc_html__('Diagnosis:','doccure').'</b><br>';
					$html_new	.= ''.esc_html($prescription_details['_medical_history']).' ';
				}
				$html_new	.= '</td>
				</tr>
			</table>';
				if( !empty( $medicine ) ){

					$html_new	.='<table style="width:96%;  margin:20px auto 0; table-layout: fixed; ">
				<tr style="text-align:left;">
					<td width="100%">';

					$html_new	.= '<b>'.esc_html__('Medications:','doccure').'</b>';
                $html_new	.= '</td>
				</tr>
			</table>';

					$html_new	.= '<table style="width: 95%; margin: 20px auto;font-family: sans-serif;table-layout: fixed;">';
					$html_new .= '<thead>
						<tr style="text-align: left; border-radius:5px 0 0;">
							<th style="width:10%; padding: 15px 20px;background: #f5f5f5; font-size:14px;">'.esc_html__('Name','doccure').'</th>
							<th style="width:10%; padding: 15px 20px;background: #f5f5f5; font-size:14px;">'.esc_html__('Types','doccure').'</th>
							<th style="width:15%; padding: 15px 20px;background: #f5f5f5; font-size:14px;">'.esc_html__('Duration','doccure').'</th>
							<th style="width:15%; padding: 15px 20px;background: #f5f5f5; font-size:14px;">'.esc_html__('Usage','doccure').'</th>
							<th style="width:25%; padding: 15px 20px;background: #f5f5f5; font-size:14px;">'.esc_html__('Details','doccure').'</th>
						</tr>
					</thead>
					<tbody>';
					foreach($medicine as $vals ) { 
						$name					= !empty($vals['name']) ? esc_html($vals['name']) : '';
						$medicine_duration 		= !empty($vals['medicine_duration']) ? get_term_by('id', $vals['medicine_duration'], 'medicine_duration',ARRAY_A) : '';
						$medicine_duration		= !empty($medicine_duration['name']) ? $medicine_duration['name'] : '';
						$medicine_types 		= !empty($vals['medicine_types']) ? doccure_get_term_by_type('id', $vals['medicine_types'], 'medicine_types','name') : '';
						$medicine_types			= !empty($medicine_types) ? $medicine_types : '';

						$medicine_usage 			= !empty($vals['medicine_usage']) ? doccure_get_term_by_type('id', $vals['medicine_usage'], 'medicine_usage','name') : '';
						$medicine_usage				= !empty($medicine_usage) ? $medicine_usage : '';

						$detail						= !empty($vals['detail']) ? esc_html($vals['detail']) : '';

						$html_new	.= '<tr>';
						if( !empty($vals) ){
								$html_new	.= '<td style="padding: 15px 20px; border-top: 1px solid #e2e2e2; font-size:14px;">'.esc_html($name).'</td>';
								$html_new	.= '<td style="padding: 15px 20px; border-top: 1px solid #e2e2e2; font-size:14px;">'.esc_html($medicine_types).'</td>';
								$html_new	.= '<td style="padding: 15px 20px; border-top: 1px solid #e2e2e2; font-size:14px;">'.esc_html($medicine_duration).'</td>';
								$html_new	.= '<td style="padding: 15px 20px; border-top: 1px solid #e2e2e2; font-size:14px;">'.esc_html($medicine_usage).'</td>';
								$html_new	.= '<td style="padding: 15px 20px; border-top: 1px solid #e2e2e2; font-size:14px;">'.esc_html($detail).'</td>';
							}			
						$html_new	.= '</tr>';
					}
					
					$html_new	.= '</table>';
				}
		
				if( !empty( $laboratory_tests_name ) ){

					$html_new	.='<table style="width:96%;  margin:20px auto 0; table-layout: fixed; ">
					<tr style="text-align:left;">
						<td width="100%">';

					$html_new	.= ''.esc_html__('Required laboratory tests*','doccure').'<br>';
					$html_new		.= ''.esc_html($laboratory_tests_name).'';
					$html_new	.= '</td>
				</tr>
			</table>';
				}
		
		 
        $html_new	.= '</main>
    </body>
</html>';



		$html = '<html>
		<head>
			<style>
				@page {
					margin: 10px 0px 50px 0px;
				}
				@page { margin: 0; }
 				*{box-sizing: border-box;}
 				 body { margin: 0px;  word-wrap:break-word;  }
				  body  h4{  position:relative; display:block;  }

				header {
					top: -30px;
					left: 0px;
					right: 0px;
					height: auto;
					position:relative;
					border-radius:5px;
					font-family: sans-serif;
					 
					background-position: top;
					background-size: 100% 100%;
					background-repeat: no-repeat;
				}
				table { border-collapse: collapse; display:table;}
			</style>
		</head>
		<body style="font-family: sans-serif; margin-top:0;padding-top:30px;">

		

			<div style="width:100%;  text-align:center; font-family: sans-serif;padding:0 0 30px;"> ';
			
			 
 	$html	.= '
 			

				<table style="width:96%;  margin:20px auto 0; table-layout: fixed; ">
					<tr style="text-align:left;">
						<td width="100%">';
 							 
			
							if( !empty($location_title) ){
								$html	.= '<b>'.$location_title.'</b><br>';
							}
		
							if( !empty($registration_number) ){
								$html	.= '<b>'.esc_html__('Doctor Registration ID:','doccure').' '.$registration_number.'</b><br>';
							}
		
							if( !empty($address) ){
								$html	.= ''.$address.'<br>';
							}
				
							if( !empty($location) ){
								$html	.= ''.$location.'<br>';
							}
				
							if( !empty($mobile_number) ){
								$html	.= ''.$mobile_number.'<br>';
							}
				
							if( !empty($email_info) ){
								$html	.= ''.is_email($email_info).'<br>';
							}
				
							if( !empty($web_url) ){
								$html	.= ''.esc_url($web_url).'';
							}
							
						$html	.= '</td>
					</tr>
				</table>';
				$html	.='<table style="width:96%; margin:20px auto 0;table-layout: fixed;" >
								<tr style="text-align:left;">';
									if( !empty($prescription_details['_patient_name'])){
										$html	.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><b>'.esc_html__('Name:','doccure').'</b>'.$prescription_details['_patient_name'].'</td>';
									}

									if( !empty($prescription_details['_age'])){

										$html		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><b>'.esc_html__('Age:','doccure').'</b>'.$prescription_details['_age'].' '.esc_html__('year','doccure').'</td>';

									}
		
					$html		.='</tr>';
				
				if( !empty($prescription_details['_gender'])  ){
					$html		.='<tr style="text-align:left;">';
						if( !empty($prescription_details['_gender'])){
							$gender_title	= $prescription_details['_gender'] === 'female' ? esc_html__('Female','doccure') : esc_html__('Male','doccure');
							$html		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><b>'.esc_html__('Gender:','doccure').'</b>'.$gender_title.'</td>';
						}

						if( !empty($prescription_details['_marital_status'])){
							$term 			= !empty($prescription_details['_marital_status']) ? get_term( $prescription_details['_marital_status'], 'marital_status' ) : '';
							$status_name	= !empty($term->name) ? $term->name : '';
	
							$html		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><b>'.esc_html__('Marital status:','doccure').'</b>'.$status_name.'</td>';
	
						}

						

					$html		.='</tr>';
				}
				if(   !empty($prescription_details['_address'])){
					$html		.='<tr style="text-align:left;">';
				if( !empty($prescription_details['_address'])){
					$html		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><br><b>'.esc_html__('Address:','doccure').'</b><br>'.$prescription_details['_address'].'</td>';

				}
				$html		.='</tr>';
			}
				if( !empty($prescription_details['_marital_status']) || !empty($prescription_details['_childhood_illness'])){
					$html		.='<tr style="text-align:left;"><br>';
					


					if( !empty($prescription_details['_childhood_illness'])){
						$child_illness		= '';
						$counter_illness	= 0;
						$total_illness		= count($prescription_details['_childhood_illness']);
						foreach($prescription_details['_childhood_illness'] as $illness){
							$counter_illness++;
							$term 			= !empty($illness) ? get_term_by('id', $illness, 'childhood_illness') : '';
							$illness_name	= !empty($term->name) ? $term->name : '';
							$child_illness	.= $total_illness > $counter_illness ? $illness_name.',' : $illness_name;
						}

						$html		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><br><b>'.esc_html__('Child illness:','doccure').'</b><br>'.esc_html($child_illness).'</td>';

					}

					$html		.='</tr>';
				}
				
				if( !empty($prescription_details['_diseases']) || !empty( $prescription_details['_vital_signs'] )){
					$html		.='<tr style="text-align:left;">';

					if( !empty($prescription_details['_diseases'])){
						$diseases_name		= '';
						$counter_diseases	= 0;
						$total_diseases		= count($prescription_details['_diseases']);

						foreach($prescription_details['_diseases'] as $diseases){
							$counter_diseases++;
							$term 			= !empty($diseases) ? get_term_by('id', $diseases, 'diseases') : '';
							$dis_name		= !empty($term->name) ? $term->name : '';
							$diseases_name	.= $total_diseases > $counter_diseases ? $dis_name.',' : $dis_name;
						}


						$html		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><br><b>'.esc_html__('Diseases:','doccure').'</b><br>'.esc_html($diseases_name).'</td>';

					}


					if( !empty( $prescription_details['_vital_signs'] ) ){

						$counter_sign		= 0;
						$vital_signs_name	= array();
						$total_sign			= count($prescription_details['_vital_signs']);
						foreach($prescription_details['_vital_signs'] as $key => $val ) { 
							$counter_sign++;
							if( !empty($val) ){
								$term 				= !empty($key) ? get_term_by('id', $key, 'vital_signs') : '';
								$sing_val			= !empty($val['value']) ? $val['value'] : '';
								$vital_signs		= !empty($term->name) ? $term->name. '('.$sing_val.')' : '';
								$vital_signs_name[]	.= $vital_signs;

							}
						}

						$html		.= '<td width="100%" style="text-align:left;box-sizing: border-box;"><br><b>'.esc_html__('Vital signs:','doccure').'</b><br>'.nl2br(implode(',<br>',$vital_signs_name)).'</td>';

					}

					$html	.='</tr>';
				}
					
				$html	.='</table>';
				
				$html	.='<table style="width:96%;  margin:20px auto 0; table-layout: fixed; ">
				<tr style="text-align:left;">
					<td width="100%">';

				if( !empty($prescription_details['_medical_history'] ) ){
					$html	.= '<b>'.esc_html__('Diagnosis:','doccure').'</b><br>';
					$html	.= ''.esc_html($prescription_details['_medical_history']).' ';
				}
				$html	.= '</td>
				</tr>
			</table>';
				if( !empty( $medicine ) ){

					$html	.='<table style="width:96%;  margin:20px auto 0; table-layout: fixed; ">
				<tr style="text-align:left;">
					<td width="100%">';

					$html	.= '<b>'.esc_html__('Medications:','doccure').'</b>';
                $html	.= '</td>
				</tr>
			</table>';

					$html	.= '<table style="width: 95%; margin: 20px auto;font-family: sans-serif;table-layout: fixed;">';
					$html .= '<thead>
						<tr style="text-align: left; border-radius:5px 0 0;">
							<th style="width:10%; padding: 15px 20px;background: #f5f5f5; font-size:14px;">'.esc_html__('Name','doccure').'</th>
							<th style="width:10%; padding: 15px 20px;background: #f5f5f5; font-size:14px;">'.esc_html__('Types','doccure').'</th>
							<th style="width:15%; padding: 15px 20px;background: #f5f5f5; font-size:14px;">'.esc_html__('Duration','doccure').'</th>
							<th style="width:15%; padding: 15px 20px;background: #f5f5f5; font-size:14px;">'.esc_html__('Usage','doccure').'</th>
							<th style="width:25%; padding: 15px 20px;background: #f5f5f5; font-size:14px;">'.esc_html__('Details','doccure').'</th>
						</tr>
					</thead>
					<tbody>';
					foreach($medicine as $vals ) { 
						$name					= !empty($vals['name']) ? esc_html($vals['name']) : '';
						$medicine_duration 		= !empty($vals['medicine_duration']) ? get_term_by('id', $vals['medicine_duration'], 'medicine_duration',ARRAY_A) : '';
						$medicine_duration		= !empty($medicine_duration['name']) ? $medicine_duration['name'] : '';
						$medicine_types 		= !empty($vals['medicine_types']) ? doccure_get_term_by_type('id', $vals['medicine_types'], 'medicine_types','name') : '';
						$medicine_types			= !empty($medicine_types) ? $medicine_types : '';

						$medicine_usage 			= !empty($vals['medicine_usage']) ? doccure_get_term_by_type('id', $vals['medicine_usage'], 'medicine_usage','name') : '';
						$medicine_usage				= !empty($medicine_usage) ? $medicine_usage : '';

						$detail						= !empty($vals['detail']) ? esc_html($vals['detail']) : '';

						$html	.= '<tr>';
						if( !empty($vals) ){
								$html	.= '<td style="padding: 15px 20px; border-top: 1px solid #e2e2e2; font-size:14px;">'.esc_html($name).'</td>';
								$html	.= '<td style="padding: 15px 20px; border-top: 1px solid #e2e2e2; font-size:14px;">'.esc_html($medicine_types).'</td>';
								$html	.= '<td style="padding: 15px 20px; border-top: 1px solid #e2e2e2; font-size:14px;">'.esc_html($medicine_duration).'</td>';
								$html	.= '<td style="padding: 15px 20px; border-top: 1px solid #e2e2e2; font-size:14px;">'.esc_html($medicine_usage).'</td>';
								$html	.= '<td style="padding: 15px 20px; border-top: 1px solid #e2e2e2; font-size:14px;">'.esc_html($detail).'</td>';
							}			
						$html	.= '</tr>';
					}
					
					$html	.= '</table>';
				}
		
				if( !empty( $laboratory_tests_name ) ){

					$html	.='<table style="width:96%;  margin:20px auto 0; table-layout: fixed; ">
					<tr style="text-align:left;">
						<td width="100%">';

					$html	.= ''.esc_html__('Required laboratory tests*','doccure').'<br>';
					$html		.= ''.esc_html($laboratory_tests_name).'';
					$html	.= '</td>
				</tr>
			</table>';
				}
		
			$html	.='</div>';
			$html .= '</body></html>';
		return $html_new;
	}
	add_filter('doccure_pdf', 'doccure_pdf',10,1);
}

/**
 * Check Video URL
*/
if(!function_exists('doccure_check_video_url')) {
    function doccure_check_video_url($url){
		$return 	= false;
		$video_platform 	= array('youtube','vimeo','dailymotion','yahoo','bliptv','veoh','viddler');
		$video_platform		= apply_filters('doccure_filter_video_url',$video_platform);
		if (filter_var($url, FILTER_VALIDATE_URL)) {
			foreach ($video_platform as $val) {
				if (strpos($url, $val) !== FALSE) { 
					$return = true;
				}
			}
		}
		return $return;
	}
}