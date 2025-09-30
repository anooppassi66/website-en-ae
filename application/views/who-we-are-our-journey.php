<!DOCTYPE html>
<html lang="en">
<head>
  <title>About Us - Water & Shark: Global Consulting Firm</title>
  <meta charset="utf-8">
  <meta title="About Us - Water & Shark: Global Consulting Firm">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Discover the essence of Water & Shark - our commitment to excellence and expertise in consulting services.">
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
    <a href="<?php echo base_url(); ?>about/who-we-are-our-journey">
      <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Our Journey</button>
    </a>
  </div>

  <!-- Banner -->
  <div class="lg:flex  w-full">
    <div class="bg-black w-full text-white px-4 flex flex-col gap-12 mb-16 lg:flex-row lg:justify-between lg:pl-16 lg:pr-0 ">
      <div class="flex flex-col lg:justify-center gap-12">
        <span class="font-outfit font-normal text-sm bg-blue-light px-6 py-2 mt-12 w-fit lg:text-base">Who we are</span>
        <div class="font-crimson font-semibold text-2xl lg:text-4xl">Our Journey</div>
      </div>
      <img src="<?php echo base_url(); ?>assets/images/our-journey.jpg" class="mb-[-4rem] lg:h-[60vh] lg:mt-20" alt="" />
    </div>
  </div>

  <!-- About -->
  <div class="flex flex-col gap-8 font-outfit font-normal text-sm mx-4 mt-20 lg:text-base lg:gap-12 lg:mx-64 lg:mt-20">
    <span>Twelve years ago, we started as a modest dream in a small office in Mumbai. Through unwavering
dedication, hard work, and perseverance, Water & Shark (W&amp;S) has since evolved into a global
leader—an esteemed network of full-service international law and Chartered Accountancy firms. Now
operating in over 12 countries across four continents, we deliver comprehensive business solutions
encompassing accounting, taxation, and bespoke legal consultancy services.</span>
    <span>Water & Shark has earned a strong reputation as the preferred choice for clients seeking a wide range of services, from tax and regulatory advice to legal counsel, assurance services, and strategic business advisory. Our client-centric approach is at the heart of everything we do, ensuring that we meet the unique needs of our diverse clientele, which ranges from small and medium enterprises to unicorn companies across various sectors.</span>
    <span>Our firm has become a trailblazer in key areas such as private client practice, family office management, international tax expertise, international corporate law, risk advisory, and top-tier assurance services. Our innovative solutions and strategic foresight have cemented our status as a leading authority in the global consultancy landscape.</span>
    <span>At Water & Shark, we are more than just a consultancy firm; we are a trusted partner in your journey toward success. Our mission is to build a dynamic and innovative firm, deeply rooted in trust and transparency, that goes beyond the ordinary. We nurture businesses through personalized strategies, tailored to enhance our comprehensive suite of services.</span>
    <span>Our core values—integrity, accountability, diligence, perseverance, and discipline—form the foundation of our operations. Guided by these principles, we ensure that every client interaction is built on mutual respect and a commitment to shared success.</span>
    <span>Water & Shark is not just adapting to the global landscape; we are helping to shape it. With a culture that values innovation, transparency, and excellence, we are dedicated to leading the way for our clients, wherever their journey may take them.</span>
  </div>

  <!-- About CEO -->
  <div class="bg-gray-100 px-4 py-6 mt-8 flex flex-col lg:flex-row lg:gap-12 lg:px-64">
  <div class="w-full lg:basis-1/2">
    <iframe
      class="w-full h-64 aspect-video"
      src="https://www.youtube.com/embed/__xXWBcC4mU"
      title="YouTube video player"
      frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen>
    </iframe>
</div>
    <div class="lg:basis-1/2">
      <div class="text-blue-light font-normal font-outfit text-5xl leading-tight mb-[-3rem]">“</div>
      <div class="mx-12 font-caveat font-bold text-base lg:text-xl ">Empowering global markets through visionary leadership in law
and accounting, I am committed to moulding the future by bridging
legal expertise with financial acumen.
</div>
      <div class="text-blue-light font-normal font-outfit text-5xl float-right rotate-180 leading-tight mt-[-3rem]">“</div>
      <div class="font-crimson font-bold text-base mt-4 mx-12  lg:text-2xl">Harsh Patel</div>
      <div class="text-blue-dark font-outfit font-normal text-sm mx-12 mt-2">Global CEO of Water & Shark</div>
    </div>
  </div>


  <!-- Contact Section -->
  <?php include_once('contact-section.php') ?>

  <!--================ABOUT END =================-->
  <?php include_once('footer.php') ?>
  
  <script>
    $(document).ready(function() {
      window.history.replaceState('','',window.location.href)
      $('#upload_form').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
          url: "<?php echo base_url(); ?>admin/memberfirmmail",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function(data) {
            if (data == "yes") {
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
      });
    });
  </script>
  
  <?php include_once('bottomlink.php') ?>
</body>
</html>
