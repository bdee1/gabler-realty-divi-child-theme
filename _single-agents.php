<?php get_header(); ?>

<!-- note that the client has requested to hide the listings section on the agent profile pages -->
<script>
    jQuery(document).ready(function() {
        //if this is an agent profile page
        if (jQuery('.agent_listings').length) {
            if (jQuery('.ihf-grid-result').length == 0) {
                jQuery('.agent_listings').hide();
            }
        }
    });
</script>

<?php
  // create variables to hold the Advanced Custom Field Values
  //Agent Details
  //error_log('agent stuff');
  $agent_details = array();
  $agent_details['name']                = get_the_title();
  $agent_details['title']               = get_field('job_title');
  $agent_details['bio']                 = get_field('agent_bio');
  $agent_details['phone']               = get_field('agent_phone_number');
  $agent_details['email']               = get_field('agent_email_address');
  $agent_details['email_display']       = get_field('agent_email');

  $agent_details['zillow_profile_url']  = get_field('zillow_profile_url');

  $agent_details['realtor_profile_url'] = get_field('realtorcom_profile_url');
  $agent_details['listingsType']        = get_field('listings_type');
  $agent_details['ihf_agent_id']        = get_field('ihomefinder_agent_id');

  if (get_field('listings_sort') == 'rn') {
    $listingSortOptions                   = array("pd","pa","st","cn","ds","lpd","ln");
    $listingSortIndex                     = rand(1, count($listingSortOptions));
    $agent_details['listingSortBy']       = $listingSortOptions[$listingSortIndex];
  } else {
    $agent_details['listingSortBy']       = get_field('listings_sort');
  }


  //display either this agents listings or the featured listings from all agent_listings
  //depending on the listings_type selection on the agent page
  $agent_details['listings_sc']         = '[optima_express_agent_listings agentId="' . $agent_details['ihf_agent_id'] . '"]';
  $agent_details['listings_header']     = 'Browse My Listings';
  if ($agent_details['listingsType'] == 'featured') {
    $agent_details['listings_sc']     = '[optima_express_featured displayType="grid" sortBy="' . $agent_details['listingSortBy'] . '" resultsPerPage="9" header="true" includeMap="false"]';
    $agent_details['listings_header'] = 'Browse Featured Listings';
  }

  $agent_details['photo']               = get_the_post_thumbnail( get_the_ID(), 'full' );
  $agent_details['fub_email']           = get_field('followupbosscom_email_address');
  if ($agent_details['fub_email'] == ''){
    $agent_details['fub_email'] = 'judi.gabler@followupboss.me';
  }
  $agent_details['gallery_heading']     = get_field('photo_gallery_heading');
  $agent_details['gallery_id']          = get_field('photo_gallery_id');

  $agent_details['click_to_call']       = preg_replace('/[^0-9]/', '', $agent_details['phone']);
  if (strlen($agent_details['click_to_call']) == 7) {
    $agent_details['click_to_call'] = '1518' . $agent_details['click_to_call'];
  } elseif (strlen($agent_details['click_to_call']) == 10) {
      $agent_details['click_to_call'] = '1' . $agent_details['click_to_call'];
  } else {
    $agent_details['click_to_call'] = '15189354800';
    $agent_details['phone']         = '518.935.4800';
  }

?>

<div class="agent_details">
  <?php
    // start the wordpress loop
    if (have_posts()) : while (have_posts()) : the_post();
  ?>


    <h1 class="">
        <?php echo $agent_details['name']; ?>
    </h1>

    <h2>
      <div class="agentHeader">
        <?php echo $agent_details['title']; ?>
      </div>
      <div class="phone">
        <a href="tel:+<?php echo $agent_details['click_to_call'];?>">
          <i class="fa fa-phone" aria-hidden="true"></i>
          <?php echo $agent_details['phone']; ?>
        </a><br>
        <?php if (strlen($agent_details['email_display']) > 0){?>
        <a href="mailto:<?php echo $agent_details['email_display'];?>">
          <i class="fa fa-envelope" aria-hidden="true"></i>
          <?php echo $agent_details['email_display']; ?>
        </a>
        <?php } ?>
      </div>
      <div class="clear"></div>

    </h2>

    <div class="bio">
      <?php echo $agent_details['photo']; ?>
      <p>
        <?php echo $agent_details['bio'];?>
      </p>
      <div class="clearfix"></div>
    </div>


    <?php if (($agent_details['zillow_profile_url'] != '') || ($agent_details['realtor_profile_url'] != '')): ?>
      <div class="buttons section">
          <?php if ($agent_details['zillow_profile_url'] != ''): ?>
            <a class="btn" href="<?php echo $agent_details['zillow_profile_url']; ?>" target="_blank" aria-label="opens in new window" >View My Zillow Profile</a>
          <?php endif;?>

          <?php if ($agent_details['realtor_profile_url'] != ''): ?>
            <a class="btn" href="<?php echo $agent_details['realtor_profile_url']; ?>" target="_blank" aria-label="opens in new window">View My Realtor.com Profile</a>
          <?php endif;?>
      </div>
    <?php endif; ?>

    <!-- note that the client has requested to hide the listings section on the agent profile pages -->
    <!-- THis is done using the jquery snippet at the top of this file -->
    <div class="agent_listings section">
      <h2><?php echo $agent_details['listings_header']; ?></h2>
      <?php echo $agent_details['listings_sc'];?>
      <?php echo do_shortcode($agent_details['listings_sc']);?>
    </div>

    
    <?php if ($agent_details['gallery_id'] != ''): ?>
      <div class="gallery section">
        <h2><?php echo $agent_details['gallery_heading']; ?></h2>
        <?php echo do_shortcode('[foogallery id="' . $agent_details['gallery_id'] . '"]');?>
      </div>
    <?php endif; ?>

    <div class="contactForm section">
      <h2>Send Me a Message</h2>
      <p>Fill out the form below to send me an email and I will get back to you shortly.</p>
      <?php echo do_shortcode("[gravityform id=2 field_values='agentEmail=" . $agent_details['fub_email'] . "' ajax=true title=false description=false]");?>
    </div>

    <div id="main_content">
      <?php
        //display the main content field for this post
          the_content();
      ?>
    </div>



  <?php
    // close the wordpress loop
    endwhile;
    endif;
  ?>


</div>

<?php get_footer();

// Omit closing PHP tag to avoid "Headers already sent" issues.
