<?php
   /*
   Plugin Name: Custom Contact Form 
   Plugin URI: https://google.com
   description: This is the custom contact form plugin.
   Version: 1.2
   Author: Mr. Himanshu
   Author URI: https://google.com
   License: GPL2
   */

   //creating the payment form here

add_action( 'admin_menu', 'contact_form_link_menu' );  
function contact_form_link_menu(){    
   $page_title = 'Custom Contact Form';   
   $menu_title = 'Custom Contact Form';   
   $capability = 'manage_options';   
   $menu_slug  = 'contact_form_link_menu';   
   $function   = 'custom_contact_form_page';   
   $icon_url   = 'dashicons-form-code';   
   $position   = 10;    
   add_menu_page( $page_title, $menu_title, $capability, $menu_slug, $function, $icon_url, $position ); 
} 

if( !function_exists("contact_form_link_menu") ) {
 function extra_post_info_menu(){ 
      $function   = 'custom_contact_form_page'; 
      add_menu_page( $page_title, $menu_title, $capability, $menu_slug, $function, $icon_url, $position ); 
   }
}

if( !function_exists("custom_contact_form_page") ) { 
   function custom_contact_form_page(){ ?>   
      <h1>Contact Form</h1> 
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
      <div class="container">
      <form action="#" method="POST">
       <label for="name">Name</label>
       <input type="text" id="name" name="name" placeholder="Your name.." required>

       <label for="email">Email</label>
       <input type="email" id="email" name="email" placeholder="Your email.." required>
       <br>
       <label for="phone">Phone</label>
       <input type="number" id="phone" name="phone" placeholder="Your number.." >

       <label for="description">Description</label>
       <input type="textarea" id="description" name="description" placeholder="Message.." >

      <button type="submit" name="submit">Submit</button>
     
      </form>
      </div>
      
      




      
      <?php } 
} 




