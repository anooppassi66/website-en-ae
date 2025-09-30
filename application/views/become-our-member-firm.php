<!DOCTYPE html>
<html lang="en">

<head>
  <title>About Us - Water and Shark: Global Consulting Firm</title>
  <meta charset="utf-8">
  <meta title="About Us - Water and Shark: Global Consulting Firm">
  <meta name="viewport" content="width=device-width, initial-scale=1">      
  <meta name="description" content="Discover the essence of Water and Shark - our commitment to excellence and expertise in consulting services.">
  <meta name="robots" content="" />
  <meta name="keywords" content="" />
  <link rel="canonical" href="<?php echo base_url(); ?>about" />
  <?php include_once('headlink.php') ?>
</head>
<?php include_once('tawk.php') ?>
<body>
<div
    class="lg:sticky top-0 bg-blue-light text-white z-[60]">
    <?php include_once ('header-light.php') ?>

        <!-- INDEX -->
    </div>

    <!--================ABOUT START =================-->
  <!-- Breadcrumb -->
  <div class="flex m-4 gap-2 lg:mx-48">
      <a href="<?php echo base_url(); ?>">
        <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Home</button>
      </a>
      <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
      <a href="<?php echo base_url(); ?>about">
        <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">About</button>
      </a>
      <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
      <a href="<?php echo base_url(); ?>about/become-our-member-firm">
        <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Become Our Member Firm</button>
      </a>
     
    </div>

    <!-- Banner -->
    <div class="bg-gradient-to-b from-blue-light to-blue-dark text-white px-4 flex flex-col gap-12 mb-16 lg:flex-row lg:justify-between lg:pl-16 lg:pr-0">
      <div class="lg:flex lg:flex-col lg:justify-center lg:gap-12">
        <h1 class="font-crimson font-semibold text-2.5xl pt-20 lg:text-3xl">Become Our Member Firm</h1>
        <div class="font-outfit font-light text-sm lg:pb-16">Creating and accelerating critical advantages through cutting-edge strategy and operations</div>
      </div>
      <img src="<?php echo base_url(); ?>assets/images/member-firm.jpg" class="mb-[-4rem] lg:h-[60vh] lg:mt-20" alt="" />
    </div>

    <div class="font-outfit font-normal text-xs mx-4 pt-8 lg:text-base lg:mx-40 lg:pt-16">Water and Shark is on a mission to build a Global Community within the Finance & Accounting sector. We wish to be associated with like-minded firms, with zeal & zest just like ours. We strive to network and grow with like-minded individuals and firms. If you are looking to share, imbibe and reflect your experiences within the tax, accounting and legal services sector, we’ll be glad to have you onboard.</div>

    <div class="flex flex-col gap-12 lg:flex-row justify-around lg:bg-gray-100 lg:p-16 lg:mt-16 justify-center">
      <!-- Gains -->
      <div class="flex flex-col gap-6 lg:mx-8 lg:basis-2/3 justify-center">
        <div class="font-crimson font-semibold text-2xl mt-12 mx-4 lg:mx-16">What will you gain by being a W&S Member Firm?</div>
        <div class="m-4 border-t border-black lg:mx-16"></div>

        <ul class="flex flex-col my-4 mx-8 gap-4 list-disc lg:mx-16">
          <li class="text-gray-300 font-outfit font-normal text-base">Shared Resources across the member firms such as newsletters, seminars etc.</li>
          <li class="text-gray-300 font-outfit font-normal text-base">Direct Connect with our executives for any guidance or directions</li>
          <li class="text-gray-300 font-outfit font-normal text-base">Staying updated on Industry information.</li>
          <li class="text-gray-300 font-outfit font-normal text-base">Knowledge sharing activities across member firms</li>
          <li class="text-gray-300 font-outfit font-normal text-base">A space to connect and share experiences with like-minded professionals</li>
          <li class="text-gray-300 font-outfit font-normal text-base">Access to unlimited opportunities via this growing & thriving network</li>
        </ul>
      </div>

      <!-- Contact Form -->
      <?php include_once('member_form.php') ?>

      
  <!-- Contact Section -->
  <?php include_once('contact-section.php') ?>

    <!-- Social -->
    <div class="bg-black py-8 flex justify-center gap-8 lg:hidden">
      <img src="<?php echo base_url(); ?>assets/logos/twitter-blue.svg" alt="" />
      <img src="<?php echo base_url(); ?>assets/logos/linkedin-blue.svg" alt="" />
      <img src="<?php echo base_url(); ?>assets/logos/facebook-blue.svg" alt="" />
      <img src="<?php echo base_url(); ?>assets/logos/link-blue.svg" alt="" />
    </div>


    <!--================ABOUT END =================-->
  <?php include_once('footer.php') ?>
  
  <script>
$(document).ready(function() {
window.history.replaceState('','',window.location.href)
        $('#upload_form').on('submit', function(e) {
                    e.preventDefault();
               
                    $.ajax({
                        url: "<?php echo base_url(); ?>admin/memberfirmmail",
                        method:"POST",  
                        data: new FormData(this),   
                        contentType: false,  
                        cache: false,  
                        processData:false, 
                        success: function(data) {
                     if(data=="yes") {
                     $('#upload_form')[0].reset();     
                      $("#msg").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Response send successfully</strong></div>');
                                setTimeout(function() {
                                    $(".alert").fadeTo(100, 0).slideUp(100, function() {
                                        $(this).remove();
                                    });
                                }, 2000);
                          
                                
                            } else {
                           $("#msg").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Something went wrong!</strong></div>');
                                setTimeout(function() {
                                    $(".alert").fadeTo(100, 0).slideUp(100, function() {
                                        $(this).remove();
                                    });
                                }, 2000);
                            }
                        }
                    });
                
                }
             ); 
            });
    
</script>
    

  <?php include_once('bottomlink.php') ?>
</body>

</html>