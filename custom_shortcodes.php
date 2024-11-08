<?php
  function sc_agent_contact_form_with_fub() {
    //get the agent's fub email address from ACF custom field
    $agent_fub_email = get_field('followupbosscom_email_address');
    if ($agent_fub_email == ''){
      //if none specified, then defautl to Judi
      $agent_fub_email = 'judi.gabler@followupboss.me';
    }
    
    return do_shortcode("[gravityform id=2 field_values='agentEmail=" . $agent_fub_email . "' ajax=true title=false description=false]");
  }
  add_shortcode('agent_contact_form', 'sc_agent_contact_form_with_fub');


  function sc_agent_profile_gallery() {
    //get the agent's Foo Gallery ID.  If its blank then do not build out the shortcode.
    $agent_gallery = get_field('photo_gallery_id');
    if ($agent_gallery == ''){
      return '';
    }
    
    return do_shortcode('[foogallery id="' . $agent_gallery . '"]');
    
  }
  add_shortcode('agent_gallery', 'sc_agent_profile_gallery');
?>