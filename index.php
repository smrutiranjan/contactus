<?php

/*

Plugin Name: mycontactus

Plugin URI:http://github.com/smrutiranjan/contactus

Description: This is a custom plugin used to display contact us pop up while class or rel is contactus on menu tag

Author: Smrutiranjan

Author URI: http://smrutiranjan.in

Version: 1.1

*/

register_activation_hook(__FILE__,'mycontactus_install');

function mycontactus_install()

{

	flush_rewrite_rules();

}



if ( is_admin() ){ // admin actions

	

} else {

	add_action('init', 'mycontactus_stylesheet' ); 	

}
$cctr=0;
// Register the Contact Form Shortcode
function custom_contact_form() {
	$cctr++;
	// Check if session is not already started
	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
	$csrf_token = "ginocontact".rand(1, 9);
	$_SESSION['mycsrf'] = $csrf_token;
	session_write_close(); // Close session before any HTTP requests
    // CSRF Security: Generate a nonce field
    $nonce = wp_nonce_field($csrf_token, 'mycsrf', true, false);
	// Generate random numbers for CAPTCHA	
	/*$num1 = rand(1, 9);
	$num2 = rand(1, 9);
	$_SESSION['captcha_result'] = $num1 + $num2;*/
    // Contact form HTML
    $form_html = '
        <form method="post" action="" id="mcntfrm'.$cctr.'">		
            ' . $nonce . '
            <div class="form-group mt-3">
                <label for="name">Your Name:</label><br>
                <input type="text" class="form-control" name="name" id="yname'.$cctr.'" required>
            </div>
            <div class="form-group mt-3">
                <label for="email">E-mail:</label><br>
                <input type="email" class="form-control" name="email" id="email'.$cctr.'" required>
            </div>
            <div class="form-group mt-3">
                <label for="message">Message:</label><br>
                <textarea name="message" class="form-control" id="message'.$cctr.'" required rows="3"></textarea>
            </div>
			<input type="text" name="website" id="website" style="display:none">
			<input type="text" name="botcheck" id="botcheck" style="display:none" tabindex="-1" autocomplete="off">
            <div class="form-group mt-5">
				<input type="hidden" name="action" value="sendcnt"/>
                <input type="button" name="submit_contact_form" class="btn btn-primary" value="Send Message" onclick="validatecnt'.$cctr.'(\''.$cctr.'\',event)" id="cntbtn'.$cctr.'">
            </div>
			<div class="form-group mt-5" id="out'.$cctr.'"></div>
        </form><script>function validatecnt'.$cctr.'(ids,event){
			 event.preventDefault(); // Prevent normal form submission
			var $myqry = jQuery.noConflict();
			// Serialize the form data
             var formData = $myqry("#mcntfrm"+ids).serialize();
			/** Ajax Call */
	$myqry.ajax({
		cache: false,
		timeout: 8000,
		url: "'.admin_url("admin-ajax.php").'",
		type: "POST",
		data: formData,

		beforeSend: function() {
			$myqry( "#out"+ids).html("Processing...");	
			$myqry( "#cntbtn"+ids).attr("disabled",true);		
		},

		success: function( data, textStatus, jqXHR ){
			$myqry( "#cntbtn"+ids).attr("disabled",false);
			$myqry( "#out"+ids).html( data );
			$myqry( "#yname"+ids).val("");
			$myqry( "#email"+ids).val("");
			$myqry( "#message"+ids).val("");
		},
		error: function( jqXHR, textStatus, errorThrown ){
			console.log( "The following error occured: " + textStatus, errorThrown );	
		},

		complete: function( jqXHR, textStatus ){
		}

	});
	return false;
		}</script><div style="text-align: center;"><a title="Call Travelwheels" href="tel:0412766616" style="font-size: 1.5em;">Phone: 0412766616</a></div>
    ';

    return $form_html;
} 


add_shortcode('custom_contact_form', 'custom_contact_form');

// 🛡️ Content Quality Validation - Detect spam/gibberish
if (!function_exists('is_gibberish')) {
function is_gibberish($text, $min_length = 8) {
    if (strlen($text) < $min_length) return false;
    
    // Remove spaces and convert to lowercase
    $clean = preg_replace('/\s+/', '', strtolower($text));
    
    // Check 1: High ratio of consonants to vowels (random strings have this)
    $vowels = preg_match_all('/[aeiou]/', $clean);
    $consonants = preg_match_all('/[bcdfghjklmnpqrstvwxyz]/', $clean);
    $total_letters = $vowels + $consonants;
    
    if ($total_letters > 0) {
        $consonant_ratio = $consonants / $total_letters;
        // Random strings typically have > 70% consonants
        if ($consonant_ratio > 0.75 && $total_letters >= 10) {
            return true;
        }
    }
    
    // Check 2: Repeated character patterns (like "abcabc" or "xyzxyz")
    if (preg_match('/(.{3,})\1{2,}/', $clean)) {
        return true;
    }
    
    // Check 3: Too many consecutive consonants (5+)
    if (preg_match('/[bcdfghjklmnpqrstvwxyz]{5,}/i', $text)) {
        return true;
    }
    
    // Check 4: Character diversity - legitimate text has more variety
    $unique_chars = count(array_unique(str_split($clean)));
    $total_chars = strlen($clean);
    if ($total_chars > 0) {
        $diversity = $unique_chars / $total_chars;
        // Random strings have lower diversity (< 0.4 for long strings)
        if ($total_chars >= 15 && $diversity < 0.35) {
            return true;
        }
    }
    
    // Check 5: Contains common dictionary words (legitimate messages usually do)
    $common_words = ['the', 'and', 'for', 'are', 'but', 'not', 'you', 'all', 'can', 'her', 'was', 'one', 'our', 'out', 'day', 'get', 'has', 'him', 'his', 'how', 'its', 'may', 'new', 'now', 'old', 'see', 'two', 'way', 'who', 'boy', 'did', 'its', 'let', 'put', 'say', 'she', 'too', 'use', 'by', 'from', 'us', 'page', 'contact', 'test', 'message', 'about', 'with', 'this', 'have', 'your', 'need', 'want', 'car', 'cars', 'sale', 'buy', 'inquiry', 'regarding', 'thanks', 'thank', 'hello', 'hi', 'dear', 'regards', 'sent'];
    $text_lower = strtolower($text);
    $word_count = 0;
    foreach ($common_words as $word) {
        if (strpos($text_lower, $word) !== false) {
            $word_count++;
        }
    }
    // If no common words found in a long string, likely spam (require longer text to reduce false positives)
    if (strlen($text) >= 35 && $word_count === 0) {
        return true;
    }
    
    return false;
}
}

// Handle Form Submission
function sendcnt() {
   // Check if session is not already started
   if (session_status() === PHP_SESSION_NONE) {
       session_start();
   }
   
   // Store CSRF value before closing session
   $csrf_value = isset($_SESSION['mycsrf']) ? $_SESSION['mycsrf'] : '';
   
   // 🔐 Security: Honeypot + CSRF Validation
   if (
       !empty($_POST['botcheck']) ||
       !isset($_POST['mycsrf']) || 
       !wp_verify_nonce($_POST['mycsrf'], $csrf_value)
   ) {
       session_write_close(); // Close session before wp_die
       wp_die('<div class="alert alert-danger" role="alert">Security check failed!</div>');
   }
   
   session_write_close(); // Close session before any HTTP requests

        // 🧹 Sanitize and retrieve form inputs
        $name    = sanitize_text_field(strip_tags($_POST['name'] ?? ''));
        $email   = sanitize_email(strip_tags($_POST['email'] ?? ''));
        $message = sanitize_textarea_field(strip_tags($_POST['message'] ?? ''));
		
        // 🚨 Validate required fields
        if (empty($name) || empty($email) || empty($message)) {
            wp_die('<div class="alert alert-danger" role="alert">Please fill in all required fields!</div>');
        }
        
        // Validate email
        if (!is_email($email)) {
           wp_die('<div class="alert alert-danger" role="alert">Invalid email address!</div>');
        }

        // 🛡️ Content Quality Validation - Detect spam/gibberish
        // Validate name quality
        if (is_gibberish($name, 5)) {
            wp_die('<div class="alert alert-danger" role="alert">Please provide a valid name.</div>');
        }
        
        // Validate message quality
        if (strlen($message) < 10) {
            wp_die('<div class="alert alert-danger" role="alert">Please provide a more detailed message (at least 10 characters).</div>');
        }
        if (is_gibberish($message, 10)) {
            wp_die('<div class="alert alert-danger" role="alert">Your message appears to contain invalid content. Please write a proper message.</div>');
        }

        // 🚫 Block disposable email domains
        $blocked_domains = [
            'email.ts','example.co','email.tst','example.com','mailinator.com','10minutemail.com','guerrillamail.com','tempmail.com',
            'trashmail.com','fakeinbox.com','dispostable.com','getnada.com',
            'yopmail.com','sharklasers.com','mintemail.com','mytrashmail.com',
            'throwawaymail.com','maildrop.cc','mailnesia.com','spamgourmet.com',
            'mailnull.com','emailondeck.com','nowmymail.com','moakt.com',
            'dropmail.me','inboxbear.com','spambox.us','tempail.com',
            'burnermail.io','tmail.io','easytrashmail.com','trashmail.ws',
            'emailtemporario.com.br','temporarymail.com','mail-temp.com','relay.firefox.com'
        ];
        $email_domain = strtolower(substr(strrchr($email, "@"), 1));
        if (in_array($email_domain, $blocked_domains, true)) {
            wp_die('<div class="alert alert-danger" role="alert">Please use a valid email address from a trusted provider.</div>');
        }
        // 🛡️ Enhanced SQL injection detection
        $payload = strtolower($name . ' ' . $email . ' ' . $message . ' ' . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        $bad_patterns = [
            '/\b(union\s+select|select\s+.*\s+from|insert\s+into|update\s+.*\s+set|delete\s+from|drop\s+table)\b/i',
            '/(--\s|;\s*$|\/\*.*\*\/)/i',
            '/(\bor\s+1\s*=\s*1|\band\s+1\s*=\s*1)/i',
            '/(\bexec\s*\(|\bsp_executesql\b)/i',
            '/\b(dbms_pipe|dbms_lock|dbms_sleep|waitfor\s+delay|benchmark\s*\(|sleep\s*\()/i',
            '/(chr\s*\(|ascii\s*\(|char\s*\(|substring\s*\(|substr\s*\()/i',
            '/(\|\||concat\s*\(|concat_ws\s*\()/i',
            '/(information_schema|sys\.|pg_|mysql\.)/i',
            '/(load_file\s*\(|into\s+outfile|into\s+dumpfile)/i',
            '/(xp_cmdshell|sp_executesql|openrowset)/i',
            '/(\|\|.*\|\||\'\|\||\|\|\')/i',
            '/(dbms_pipe\.receive_message|waitfor\s+delay|benchmark\s*\(.*,.*\))/i',
            '/(extractvalue\s*\(|updatexml\s*\(|exp\s*\(|floor\s*\(.*rand\s*\(\))/i',
            '/(\band\s+.*\s*=\s*.*\s*and|\bor\s+.*\s*=\s*.*\s*or)/i'
        ];
        
        foreach ($bad_patterns as $pattern) {
            if (preg_match($pattern, $payload)) {
                $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'];
                error_log("Suspected SQL injection attempt from $ip : $payload");
                wp_die('<div class="alert alert-danger" role="alert">Invalid input detected. Please check your message and try again.</div>');
            }
        }

        // ⏳ Rate limit by IP (5 minutes)
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'];
        $transient_key = 'sendcnt_ip_' . md5($ip);
        if (get_transient($transient_key)) {
            wp_die('<div class="alert alert-danger" role="alert">You\'ve already submitted a message. Please wait 5 minutes before trying again.</div>');
        }
        set_transient($transient_key, 'submitted', 5 * MINUTE_IN_SECONDS);

		if (!empty($_POST['website'])) { // if website field is filled it means it is filled by a bot
			// Detected as spam, do not process
			wp_die('<div class="alert alert-danger" role="alert">Spam detected.</div>');
		}
        // 🛡️ Clean headers to prevent header injection
        $safe_name  = str_replace(["\r", "\n"], '', $name);
        $safe_email = str_replace(["\r", "\n"], '', $email);

        // 📩 Send the email
        $to      = get_option('admin_email'); // Default recipient is the WordPress admin email
        $subject = 'New contact us message - Travelwheels - ' . $safe_name;
        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . ucwords($safe_name) . ' <' . $safe_email . '>',
            'Cc: gino@travelwheels.com.au',
            'Cc: mike.peace@gmail.com',
            'Cc: smrutiniit@gmail.com'
        ];	 
        $email_message = '
            <h2>Travelwheels Contact Form Message</h2>
            <p><strong>Name:</strong> ' . esc_html($safe_name) . '</p>
            <p><strong>E-mail:</strong> ' . esc_html($safe_email) . '</p>
            <p><strong>Message:</strong><br>' . nl2br(esc_html($message)) . '</p>
        ';
		add_filter( 'wp_mail_content_type', 'set_customrentalhtml_content_type12' );
        // Attempt to send the email
        $sent = wp_mail('info@travelwheels.com.au', $subject, $email_message, $headers);
		remove_filter( 'wp_mail_content_type', 'set_customrentalhtml_content_type12' );
		
		$subject1 = "Thank you for emailing Travelwheels Campervans.  We will reply as soon as possible";
		$headers1 = [
            'Content-Type: text/html; charset=UTF-8',
            'From: Travelwheels <info@travelwheels.com.au>'
        ];	
		$body="<p>Hello and thank you for contacting Travelwheels Campervans.</p>
    <p>This is a quick automatic email to say we have received your message.</p>
    <p>Once we get back into the office and grab a quick coffee we will reply to your questions.</p>
    <p>If you need our help in a hurry, then we are always here to answer any urgent questions. Just pick up the phone and call or text Shaun on <a href='tel:+61421101021'  target='_blank'>+61421101021</a> here in Sydney.</p>
	<p>We look forward to talking to you soon and jumping in one of our great value for money used campervans and cars.</p>
    <p>Thanks</p>
    <p>Travelwheels Team</p>
	<p>Campervan Sales - we buy and sell campervans in Sydney</p>
	<p><a href='https://www.travelwheels.com.au/site/used-campervans-for-sale/' target='_blank'>https://www.travelwheels.com.au/site/used-campervans-for-sale/</a></p>
	<p>Campervan Hire</p>
	<p><a href='http://www.travelwheels.com.au' target='_blank'>www.travelwheels.com.au</a></p>
	<p>Ps. You can visit our depot in Sydney to test drive any of our used campervans at <a href='https://www.travelwheels.com.au/site/used-campervan-sales-sydney-office/' target='_blank'>11-15 Clevedon Street, Botany, 2019, Sydney.</a></p> <br><br>".$email_message."</p>";
		
		add_filter( 'wp_mail_content_type', 'set_customrentalhtml_content_type12' );
        // Attempt to send the email
        $sent = wp_mail($email, $subject1, $body, $headers1);
		remove_filter( 'wp_mail_content_type', 'set_customrentalhtml_content_type12' );
		
        if ($sent) {
			
			 // Insert as a custom post
			$post_id = wp_insert_post(array(
				'post_title'   => $name . " - " . $email,
				'post_content' => nl2br(esc_html($message)),
				'post_status'  => 'publish',
				'post_type'    => 'contact_submission',
			));

			// Optional: Add custom fields
			add_post_meta($post_id, 'email', $email);
			add_post_meta($post_id, 'submitted_by', $name);
			
            echo '<div class="alert alert-success" role="alert">Thank you for your message! We will get back to you soon.</div>'; 
			
        } else {
            echo '<div class="alert alert-warning" role="alert">Something went wrong. Please try again later.</div>';
        }
		// Note: Session already closed, no need to unset session variables
		exit;
}
function set_customrentalhtml_content_type12() 
{
		return 'text/html';
}
add_action('wp_ajax_sendcnt', 'sendcnt');
add_action('wp_ajax_nopriv_sendcnt', 'sendcnt');

function create_contact_submission_cpt() {
    register_post_type('contact_submission', array(
        'labels' => array(
            'name' => __('Contact Submissions'),
            'singular_name' => __('Contact Submission')
        ),
        'public' => false, // Not visible to public
        'show_ui' => true, // Show in WordPress Admin
        'supports' => array('title', 'editor', 'custom-fields'),
        'menu_icon' => 'dashicons-email', // Icon in Admin Menu
    )); 
}
add_action('init', 'create_contact_submission_cpt');


function mycontactus_stylesheet()

{

	global $post;

	wp_register_style( 'mycontactus-style', plugins_url('mycontactus-front.css', __FILE__) );

	wp_enqueue_style( 'mycontactus-style' );

}

function get_client_ip() {

    $ipaddress = '';

    if (getenv('HTTP_CLIENT_IP'))

        $ipaddress = getenv('HTTP_CLIENT_IP');

    else if(getenv('HTTP_X_FORWARDED_FOR'))

        if(strpos(getenv('HTTP_X_FORWARDED_FOR'),",") === false){$ipaddress=getenv('HTTP_X_FORWARDED_FOR');}else{

		$myip =explode(",",getenv('HTTP_X_FORWARDED_FOR'));$ipaddress=$myip[0];}

    else if(getenv('HTTP_X_FORWARDED'))

        $ipaddress = getenv('HTTP_X_FORWARDED');

    else if(getenv('HTTP_FORWARDED_FOR'))

        $ipaddress = getenv('HTTP_FORWARDED_FOR');

    else if(getenv('HTTP_FORWARDED'))

        $ipaddress = getenv('HTTP_FORWARDED');

    else if(getenv('REMOTE_ADDR'))

        $ipaddress = getenv('REMOTE_ADDR');

    else

        $ipaddress = 'UNKNOWN';

 

    return $ipaddress;

}

add_action( 'wp_ajax_mycontactuspopup', 'mycontactuspopup_init' );

add_action( 'wp_ajax_nopriv_mycontactuspopup', 'mycontactuspopup_init' );

function mycontactuspopup_init()

{
		// Close any open session before processing (this function doesn't use sessions)
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_write_close();
		}
		
		// 🔐 Security: Honeypot check
		if (!empty($_POST['botcheck'])) {
			echo '<p style="padding-top:10px;font-weight:bold;font-size:15px;color:#f00;line-height:20px;text-align:center">Security check failed!</p>';
			exit;
		}

		global $post;

		// 🧹 Sanitize inputs
		$customer_email = sanitize_email(strip_tags($_POST["email"] ?? ''));
		$customer_name = sanitize_text_field(strip_tags($_POST["yname"] ?? ''));
		$phone = sanitize_text_field(strip_tags($_POST["phone"] ?? ''));
		$message_text = sanitize_textarea_field(strip_tags($_POST["message"] ?? ''));

		// 🚨 Validate required fields
		if (empty($customer_name) || empty($customer_email) || empty($message_text)) {
			echo '<p style="padding-top:10px;font-weight:bold;font-size:15px;color:#f00;line-height:20px;text-align:center">Please fill in all required fields!</p>';
			exit;
		}

		// Validate email
		if (!is_email($customer_email)) {
			echo '<p style="padding-top:10px;font-weight:bold;font-size:15px;color:#f00;line-height:20px;text-align:center">Invalid email address!</p>';
			exit;
		}

		// 🛡️ Content Quality Validation - Detect spam/gibberish
		// Validate name quality
		if (is_gibberish($customer_name, 5)) {
			echo '<p style="padding-top:10px;font-weight:bold;font-size:15px;color:#f00;line-height:20px;text-align:center">Please provide a valid name.</p>';
			exit;
		}
		
		// Validate message quality
		if (strlen($message_text) < 10) {
			echo '<p style="padding-top:10px;font-weight:bold;font-size:15px;color:#f00;line-height:20px;text-align:center">Please provide a more detailed message (at least 10 characters).</p>';
			exit;
		}
		if (is_gibberish($message_text, 10)) {
			echo '<p style="padding-top:10px;font-weight:bold;font-size:15px;color:#f00;line-height:20px;text-align:center">Your message appears to contain invalid content. Please write a proper message.</p>';
			exit;
		}

		// 🚫 Block disposable email domains
		$blocked_domains = [
			'email.ts','example.co','email.tst','example.com','mailinator.com','10minutemail.com','guerrillamail.com','tempmail.com',
			'trashmail.com','fakeinbox.com','dispostable.com','getnada.com',
			'yopmail.com','sharklasers.com','mintemail.com','mytrashmail.com',
			'throwawaymail.com','maildrop.cc','mailnesia.com','spamgourmet.com',
			'mailnull.com','emailondeck.com','nowmymail.com','moakt.com',
			'dropmail.me','inboxbear.com','spambox.us','tempail.com',
			'burnermail.io','tmail.io','easytrashmail.com','trashmail.ws',
			'emailtemporario.com.br','temporarymail.com','mail-temp.com','relay.firefox.com'
		];
		$email_domain = strtolower(substr(strrchr($customer_email, "@"), 1));
		if (in_array($email_domain, $blocked_domains, true)) {
			echo '<p style="padding-top:10px;font-weight:bold;font-size:15px;color:#f00;line-height:20px;text-align:center">Please use a valid email address from a trusted provider.</p>';
			exit;
		}

		// 🛡️ Enhanced SQL injection detection
		$payload = strtolower($customer_name . ' ' . $customer_email . ' ' . $message_text . ' ' . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
		$bad_patterns = [
			'/\b(union\s+select|select\s+.*\s+from|insert\s+into|update\s+.*\s+set|delete\s+from|drop\s+table)\b/i',
			'/(--\s|;\s*$|\/\*.*\*\/)/i',
			'/(\bor\s+1\s*=\s*1|\band\s+1\s*=\s*1)/i',
			'/(\bexec\s*\(|\bsp_executesql\b)/i',
			'/\b(dbms_pipe|dbms_lock|dbms_sleep|waitfor\s+delay|benchmark\s*\(|sleep\s*\()/i',
			'/(chr\s*\(|ascii\s*\(|char\s*\(|substring\s*\(|substr\s*\()/i',
			'/(\|\||concat\s*\(|concat_ws\s*\()/i',
			'/(information_schema|sys\.|pg_|mysql\.)/i',
			'/(load_file\s*\(|into\s+outfile|into\s+dumpfile)/i',
			'/(xp_cmdshell|sp_executesql|openrowset)/i',
			'/(\|\|.*\|\||\'\|\||\|\|\')/i',
			'/(dbms_pipe\.receive_message|waitfor\s+delay|benchmark\s*\(.*,.*\))/i',
			'/(extractvalue\s*\(|updatexml\s*\(|exp\s*\(|floor\s*\(.*rand\s*\(\))/i',
			'/(\band\s+.*\s*=\s*.*\s*and|\bor\s+.*\s*=\s*.*\s*or)/i'
		];
		
		foreach ($bad_patterns as $pattern) {
			if (preg_match($pattern, $payload)) {
				$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'];
				error_log("Suspected SQL injection attempt from $ip : $payload");
				echo '<p style="padding-top:10px;font-weight:bold;font-size:15px;color:#f00;line-height:20px;text-align:center">Invalid input detected. Please check your message and try again.</p>';
				exit;
			}
		}

		// ⏳ Rate limit by IP (5 minutes)
		$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'];
		$transient_key = 'mycontactuspopup_ip_' . md5($ip);
		if (get_transient($transient_key)) {
			echo '<p style="padding-top:10px;font-weight:bold;font-size:15px;color:#f00;line-height:20px;text-align:center">You\'ve already submitted a message. Please wait 5 minutes before trying again.</p>';
			exit;
		}
		set_transient($transient_key, 'submitted', 5 * MINUTE_IN_SECONDS);

		$subject='contact you from contact us pop up site -'. get_bloginfo("url");				

		$message ='';		

		//$headers[] = 'From: '.ucwords($_POST["yname"]).' <'.$_POST["email"].'>'."\r\n";				

		// 🛡️ Clean headers to prevent header injection
		$safe_name  = str_replace(["\r", "\n"], '', $customer_name);
		$safe_email = str_replace(["\r", "\n"], '', $customer_email);

		$headers = [
			'Content-Type: text/html; charset=UTF-8',
			'From: ' . ucwords($safe_name) . ' <' . $safe_email . '>',
			'Cc: gino@travelwheels.com.au'
		];		

		if($phone!=""){
			$phonetxt = sanitize_text_field($_POST["urgent"] ?? '') . " " . $phone;
		} else {$phonetxt='xxx';}

		if(!empty($_POST["referrer"])){
			$referrer = esc_url_raw($_POST["referrer"]);
		} else {
			$referrer = esc_url_raw($_SERVER['HTTP_REFERER'] ?? '');
		}
		// Close any open session before making HTTP request
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_write_close();
		}
$ipdata=json_decode(file_get_contents("https://ipapi.co/".$_SERVER["HTTP_CF_CONNECTING_IP"]."/json/?key=3c1cb7bdb8e5ff351dee62f89d84a1fb0b671dc7"));
		$city=$ipdata->city;		
		global $countryarray; 
		$message .='<p>You have received the following information request through your website:</p>

		<p>Name:&nbsp;'.ucwords(esc_html($safe_name)).'</p>			

		<p>Phone:&nbsp;'.esc_html($phonetxt).'</p>

		<p>Email:&nbsp;'.esc_html($safe_email).'</p>

		<p>Message</p>

		<p>'.nl2br(esc_html($message_text)).'</p>
		';
		$message .="<p align='left'>Referrer Url: ".$referrer."</p><p align='left'>Country: ".$countryarray[$_SERVER['HTTP_CF_IPCOUNTRY']]."</p><p align='left'>City: ".$city."</p><p align='left'>IP Address:".$_SERVER['HTTP_CF_CONNECTING_IP']."</p>";
		 

		add_filter( 'wp_mail_content_type', 'set_cut_filter' );		

		//wp_mail('smrutiniit@gmail.com',$subject,$message,$headers);

		wp_mail('info@travelwheels.com.au',$subject,$message,$headers);	

		remove_filter( 'wp_mail_content_type', 'set_cut_filter' );

		
		$headers1 = [
			'Content-Type: text/html; charset=UTF-8',
			'From: Travelwheels <info@travelwheels.com.au>'
		];
		$message1="<p>Hello and thank you for contacting Travelwheels Campervans.</p>
    <p>This is a quick automatic email to say we have received your message.</p>
    <p>Once we get back into the office and grab a quick coffee we will reply to your questions.</p>
    <p>If you need our help in a hurry, then we are always here to answer any urgent questions. Just pick up the phone and call or text Shaun on <a href='tel:+61421101021'  target='_blank'>+61421101021</a> here in Sydney.</p>
	<p>We look forward to talking to you soon and jumping in one of our great value for money used campervans and cars.</p>
    <p>Thanks</p>
    <p>Travelwheels Team</p>
	<p>Campervan Sales - we buy and sell campervans in Sydney</p>
	<p><a href='https://www.travelwheels.com.au/site/used-campervans-for-sale/' target='_blank'>https://www.travelwheels.com.au/site/used-campervans-for-sale/</a></p>
	<p>Campervan Hire</p>
	<p><a href='http://www.travelwheels.com.au' target='_blank'>www.travelwheels.com.au</a></p>
	<p>Ps. You can visit our depot in Sydney to test drive any of our used campervans at <a href='https://www.travelwheels.com.au/site/used-campervan-sales-sydney-office/' target='_blank'>11-15 Clevedon Street, Botany, 2019, Sydney.</a></p><br/>";
		$message1 .='
		<p>Name:&nbsp;'.ucwords(esc_html($safe_name)).'</p>			
		<p>Phone:&nbsp;'.esc_html($phonetxt).'</p>
		<p>Email:&nbsp;'.esc_html($safe_email).'</p>
		<p>Message</p>
		<p>'.nl2br(esc_html($message_text)).'</p>';
		
		add_filter( 'wp_mail_content_type', 'set_customemailhtml_content_type' );		
		wp_mail($safe_email,"Thank you for emailing Travelwheels Campervans.  We will reply as soon as possible",$message1,$headers1);	
		remove_filter( 'wp_mail_content_type', 'set_customemailhtml_content_type' );
		
		
		$lang=$_POST["lang"];

		include("{$lang}.php");

		echo '<p style="padding-top:10px;font-weight:bold;font-size:15px;color:#000;line-height:20px;text-align:center">'.$sucessmsgtxt.'</p>';

  exit;

}

function set_cut_filter() 

{

		return 'text/html';

}

add_filter( 'nav_menu_link_attributes', 'filter_contactus_click', 10, 3 );



function filter_contactus_click( $atts, $item, $args ) {

    if($atts['rel'] == 'contactus')

	{

		$atts['onclick']="displaypopupcontact();";

		$atts['target']="_self";

		$atts['href']="#";

		include("Mobile_Detect.php");

		$detect = new Mobile_Detectss;

		// Any mobile device (phones or tablets).

		if ( $detect->isMobile() ) {		

			$atts['class']="mobilecls";

		}

	}

    return $atts;

}

add_shortcode("youtubevideo","youtubevideofn");

function youtubevideofn($atts)

{

	if ( !wp_script_is( 'youtube-js', 'enqueued' ) ) {

			wp_register_script( 'youtube-js','https://www.travelwheels.com.au/static/youtube.js');

			wp_enqueue_script( 'youtube-js' );

		}

		

	$attr = shortcode_atts(

	array(

		'id' => 'YJkAk9BlcI0','width'=>'100%','height'=>'750px'

	), $atts);

	$id=$attr["id"];

	$width=$attr["width"];

	$height=$attr["height"];

	$output .='';

	$output .='<div style="clear:both;height:15px;"></div><div class="youtube" id="'.$id.'" style="width: '.$width.';height: '.$height.';"></div><div style="clear:both;height:20px;"></div>';

	return $output;

}

add_shortcode("contactuspopup","contactuspopupfn");

function contactuspopupfn($atts)

{

	$attr = shortcode_atts(

	array(

		'lang' => 'en'

	), $atts);

	

	$lang=$attr["lang"];

	include("{$lang}.php");

	

	$output='';

	$output .='<div class="block-contact" id="block-contact" style="display:none;position:absolute;">

				<div class="contact-content">

					<h3 style="text-align: center; padding-bottom: 10px; font-size: 14px;line-height:14px; font-weight: 700; letter-spacing: 1px; color:#fff; font-family: Roboto,sans-serif;">'.$calltravelwheelstxt.'</h3>

					<a class="phone-number" href="tel:+0412766616" style="color:#fff;font-family: Roboto,sans-serif;">

						<span class="flag"></span>0412766616

					</a>

				</div>

				<div class="or-divider"><span class="or-text">'.$ortxt.'</span></div>

				<div class="contact-content">

					<h3 style="text-align: center; padding-bottom: 10px; font-size: 14px; font-weight: 700; line-height:14px;letter-spacing: 1px; color:#fff; font-family:Roboto,sans-serif;">'.$contactustxt.'</h3>

					<form id="contact-form-modal" class="login-form" method="POST" name="contact-form-modal">

						<div class="form-item">

							<label class="label" style="float:left;color:#fff;margin-top:10px;font-size: 14px; font-weight: 700; line-height:14px;font-family:Roboto,sans-serif;">'.$nametxt.'</label><input type="text" class="input-text name" name="name" style="border:none;" />

						</div>

						<div class="form-item">

							<label class="label" style="float:left;color:#fff;margin-top:10px;font-size: 14px; font-weight: 700; line-height:14px;font-family:Roboto,sans-serif;">'.$emailaddresstxt.'</label>

							<input type="text" class="input-text email" name="email" style="border:none;"/>

						</div>

						<div class="form-item">

							<label class="label" style="float:left;color:#fff;margin-top:10px;font-size: 14px; font-weight: 700; line-height:14px;font-family:Roboto,sans-serif;">'.$phonenumbertxt.'</label>

							<input type="text" class="input-text phone" name="phone" style="border:none;"/>

						</div>

						<div class="form-item">

							<label class="label" style="float:left;color:#fff;margin-top:10px;font-size: 14px; font-weight: 700; line-height:14px;font-family:Roboto,sans-serif;">'.$messagetxt.'</label>

							<textarea name="message" class="input-text textarea message" style="height:120px;border:none;"></textarea>

						</div>

						<div id="resntajax"></div>

						<div class="form-submit-block">

							<input type="button" class="btncls" value="'.$sendtxt.'" id="sendquery" style="border:none;padding-top:0;width:200px;" onclick="sendquerycontactpopup(\'contact-form-modal\',\'resntajax\',\'sendquery\');trackfb(\'Lead\');">

						</div>
						<input type="hidden" name="referrer" id="referrer"/>
						<input type="hidden" name="language" value="'.$lang.'"/>
						<input type="text" name="botcheck" id="botcheck" style="display:none" tabindex="-1" autocomplete="off"/>

					</form>

					<div class="email-text" style="color:#fff">

						You can also email us at <a href="mailto:info@travelwheels.com.au" style="color:#fff;text-decoration:underline;">info@travelwheels.com.au</a>

					</div>

				</div>

				<div align="left" style="padding: 0px 0px 5px 15px;"><a href="javascript:displaypopupcontact();" style="color:#fff">[X]Close</a></div>

			</div>

	<script>

	jQuery.noConflict();

/*	jQuery("a[rel=\'contactus\'] span").click( function(){

		displaypopupcontact();

	});*/

	function displaypopupcontact()

	{
		jQuery( "#referrer").val(document.referrer);
		jQuery( "#block-contact" ).slideToggle();		

	}	

	function custtrim(s)

	{

	  return s.replace(/^\s+|\s+$/, "");

	}

	function sendquerycontactpopup(frm,ajaxdivid,btnid){

	var fld=document.forms[frm]["email"];				

	var uname=document.forms[frm]["name"];	
	var referrer=document.forms[frm]["referrer"];
	var phone=document.forms[frm]["phone"];	

	var message=document.forms[frm]["message"];

	var language=document.forms[frm]["language"];

	var tfld = custtrim(fld.value);                       

    var emailFilter = /^[^@]+@[^@.]+\.[^@]*\w\w$/ ;

    var illegalChars= /[\(\)\<\>\,\;\:\\\"\[\]]/ ;

	if (fld.value == "") {

        alert("You didn\'t enter an email address.");

		fld.focus();

		return false;

    } else if (!emailFilter.test(tfld)) {         

       alert("Please enter a valid email address.");

	   fld.focus();

	   return false;

    } else if (fld.value.match(illegalChars)) {

        alert("The email address contains illegal characters.");

		fld.focus();

		return false;

    } else {

		if(custtrim(uname.value) == ""){

			alert("please enter your name.");

			uname.focus();

			return false;

		}	

		else if(custtrim(message.value) == ""){

			alert("please enter your message.");

			return false;

		}

		else{

			jQuery.ajax({

			cache: false,

			timeout: 8000,

			url: "'.admin_url( 'admin-ajax.php' ).'",

			type: "POST",

			data: ({action:\'mycontactuspopup\', email: fld.value, yname: uname.value, phone: phone.value, message: message.value, lang: language.value,referrer: referrer.value}),

	

			beforeSend: function() {	

				jQuery( \'#\'+btnid).attr("disabled", "disabled");

				jQuery( \'#\'+btnid).attr(\'value\', \'Submitting..\');		

			},

	

			success: function( data, textStatus, jqXHR ){

				jQuery( \'#\'+ajaxdivid).html( data );

				phone.value="";message.value="";uname.value="";fld.value="";

				jQuery( \'#\'+btnid).attr(\'value\', \''.$sendtxt.'\');

				jQuery( \'#\'+btnid).removeAttr("disabled");

				setTimeout(function() {jQuery( "#block-contact" ).slideToggle();}, 2000);

			},

			error: function( jqXHR, textStatus, errorThrown ){

				console.log( \'The following error occured: \' + textStatus, errorThrown );	

			},

	

			complete: function( jqXHR, textStatus ){				

			}

	

		});

		}

    }

}

	</script>

	';

	return $output;	

}

?>