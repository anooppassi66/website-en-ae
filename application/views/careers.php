<!DOCTYPE html>
<html lang="en">

<head>
  <title>Water & Shark Careers | New Openings, Culture 💼</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="title" content="Water & Shark Careers | New Openings, Culture 💼">
  <meta name="description"
    content="Know about Water & Shark jobs and careers. Water & Shark opens doors for professional growth and development.">
  <meta name="robots" content="" />
  <meta name="keywords" content="" />
  <link rel="canonical" href="<?php echo base_url(); ?>careers" />
  <?php include_once ('headlink.php') ?>

</head>
<?php include_once ('tawk.php') ?>

<body>
    <div class="lg:sticky top-0 bg-blue-light text-white z-[60]">
        <?php include_once('header-light.php') ?>
      </div>

  <div class="text-center mx-4 items-center my-12 flex flex-col gap-8 lg:mx-16 lg:gap-12 ">
    <h1 class="font-crimson font-semibold text-2xl lg:text-4xl">
    Where Talent Grows and Success Follows - We Lead the Way
    </h1>
    <h2 class="font-outfit font-normal text-xs text-gray-300 text-center lg:text-base lg:w-[50%]">Discover what it means to belong and excel at Water & Shark.</h2>
  </div>

  <!-- Culture -->
  <div class="flex flex-col gap-12 text-center lg:mt-24 lg:mx-16">
    <!-- <h2 class="font-crimson font-semibold text-2xl lg:text-3xl">
      Our Culture
    </h2> -->
    <div class="flex flex-col gap-6 lg:flex-row items-center">
      <div class="bg-blue-light p-12 lg:basis-1/2">
        <img src="<?php echo base_url(); ?>assets/images/Careers1.jpg" alt="" />
      </div>
      <div class="mx-4 flex flex-col gap-6 items-start lg:basis-1/2">
        <h2 class="font-crimson font-semibold text-xl lg:text-2xl">Culture and Values</h2>
        <div class="border-t border-2 border-blue-light w-1/2"></div>
        <h3 class="font-outfit font-normal text-xs text-start lg:text-base">We’re driven and ambitious, but we also believe in being approachable, collaborative, and inclusive. Trust and respect are at the heart of everything we do, and we want everyone to feel supported in bringing their best selves to work. We care about each other’s well-being and have created an environment where you can grow and thrive. At Water & Shark, you can be yourself and feel confident that we’ve got your back. Together, we aim high, tackle challenges, and always deliver top-quality results.
</h3>
      </div>
    </div>
    <div class="flex flex-col gap-6 lg:flex-row-reverse items-center">
      <div class="bg-blue-light p-12 lg:basis-1/2">
        <img src="<?php echo base_url(); ?>assets/images/Careers2.jpg" alt="" />
      </div>
      <div class="mx-4 flex flex-col gap-6 items-start lg:basis-1/2">
        <h2 class="font-crimson font-semibold text-xl lg:text-2xl">Growth and Development
</h2>
        <div class="border-t border-2 border-blue-light w-1/2"></div>
        <h3 class="font-outfit font-normal text-xs text-start lg:text-base">We believe in empowering you to take charge of your career, and we’re here to support you with top-notch training and development. We want to give you opportunities that match your unique skills, knowledge, and personal aspirations. With our presence in over 12 countries, you’ll also have the chance to explore exciting international opportunities and grow on a global scale.
</h3>
      </div>
    </div>
    <div class="flex flex-col gap-6 lg:flex-row items-center">
      <div class="bg-blue-light p-12 lg:basis-1/2">
        <img src="<?php echo base_url(); ?>assets/images/Careers3.jpg" alt="" />
      </div>
      <div class="mx-4 flex flex-col gap-6 items-start lg:basis-1/2">
        <h2 class="font-crimson font-semibold text-xl lg:text-2xl">Diversity, Equity & Inclusion
</h2>
        <div class="border-t border-2 border-blue-light w-1/2"></div>
        <h3 class="font-outfit font-normal text-xs text-start lg:text-base">We value your unique perspective, background, and experiences. Our diversity drives innovative solutions, enriches our work environment, and nurtures meaningful relationships. It also opens doors to invaluable learning opportunities. Every day, we strive to cultivate a workplace where everyone feels empowered to bring their authentic selves to work and thrive.
</h3>
      </div>
    </div>
  </div>

  <!-- Job Openings -->
  <div class="mt-20 mx-4 flex flex-col gap-12 lg:mx-16">
    <h2 class="font-crimson font-semibold text-2.5xl lg:text-3xl">Job Openings</h2>
    <?php foreach ($careersall as $careersection => $careers) { ?>
      <div class="flex flex-col gap-8">
        <h2 class="font-crimson font-normal text-xl lg:font-semibold lg:text-2.5xl capitalize">
          <?php echo $careersection; ?>
        </h2>
        <?php foreach ($careers as $career) { ?>
          <div class="border-t border-gray-400/15"></div>
          <div class="flex flex-col gap-4 lg:flex-row lg:justify-between">
            <div class="basis-3/4">
              <h3 class="font-outfit font-medium text-sm font-blue-light lg:text-base">
                <?php echo $career->title; ?>
              </h3>
              <h5 class="font-outfit font-medium text-xs text-gray-500 mt-2">
                <?php echo $career->location; ?>
              </h5>
            </div>
            <div class="flex gap-8 basis-1/4">
              <a href="<?php echo base_url() . "career-details/" . $career->link; ?>">
                <button
                  class="px-4 bg-blue-light text-white font-outfit font-normal text-xs basis-1/2 py-4 lg:text-sm transition-all duration-300 hover:bg-blue-dark hover:scale-110 hover:rounded-lg hover:shadow-xl">Apply
                  Now</button></a>
              <a>
                <button shareLink="<?php echo base_url() . "career-details/" . $career->link; ?>"
                  shareTitle="<?php echo $career->title; ?>"
                  class="px-4 border border-black font-outfit font-normal text-xs basis-1/2 py-4 flex gap-4 items-center justify-center lg:text-sm transition-all duration-300 hover:scale-110 hover:shadow-xl hover:rounded-lg share-btn">
                  <span>Share</span>
                  <img src="<?php echo base_url(); ?>assets/icons/share.svg" alt="" />
                </button> </a>
            </div>
          </div>
        <?php } ?>
      </div>
    <?php } ?>

  </div>

  <section class="bg-blue-dark px-8 py-16 mt-12 flex flex-col items-center justify-center gap-12 text-white text-center">
    <h2 class="font-crimson font-semibold text-2xl lg:text-3xl">Don't see the role you're interested in?</h2>
    <p class="font-outfit text-xs lg:text-sm">
      We’re always looking for talented people to join our team. Submit your resume, and we'll reach out for future roles.
    </p>
    <button class="bg-black w-[80%] flex justify-center items-center py-4 lg:w-[30%] hover:scale-110 hover:rounded-lg hover:shadow-xl transition-all duration-300" id="cv-button">
      <span class="font-outfit text-sm lg:text-base">Send us your CV</span>
      <img src="<?php echo base_url(); ?>assets/icons/right-arrow-white.svg" alt="Submit CV">
    </button>
  </section>

  <div id="cv-popup" class="hidden z-70 fixed inset-0 bg-black bg-opacity-50 overflow-auto w-full h-full flex justify-center items-center">
    <div  class="fixed z-20 bg-gray-100 w-[calc(100vw-2rem)] mx-auto mt-4 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 flex flex-col gap-4 px-4 py-4 lg:w-[40%] lg:py-4 lg:px-4 rounded-lg shadow-lg" style="height: auto; overflow-y: auto;">
      <img id="cv-cancel-btn2" src="<?php echo base_url()?>assets/icons/close.svg" alt="" aria-role="cancel" class="absolute top-2 right-[1%] w-4 cursor-pointer">
      <form class="flex flex-col gap-4" id="upload_form" action="<?php echo site_url('mail/submit'); ?>" method="post" enctype="multipart/form-data">
          <div class="flex flex-col gap-2">
              <label for="name" class="font-outfit font-medium text-xs">Name</label>
              <input type="text" name="name" class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm text-sm" placeholder="Your Name" required />
          </div>
          <div class="flex flex-col gap-2">
              <label for="email" class="font-outfit font-medium text-xs">Email</label>
              <input type="email" name="email" class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm text-sm" placeholder="Your Email" required />
          </div>
          <div class="flex flex-col gap-2">
              <label for="contact" class="font-outfit font-medium text-xs">Phone number</label>
              <input type="text" name="contact" class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm text-sm" placeholder="Your Phone Number" required />
              
          </div>
          <div class="flex flex-col gap-2">
              <label for="cv_file" class="font-outfit font-medium text-xs">Upload CV</label>
              <input type="file" name="cv_file" id="cv_file" accept=".pdf, .doc, .docx" class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm text-sm" />
          </div>
          <div id="output" class="mt-4 text-xs"></div>
          <div class="submit-button flex flex-col lg:flex-row gap-4 items-center justify-center">
              <button id="cv-submit-btn" class="w-full lg:w-[40%] bg-blue-light text-white px-4 py-3 font-outfit font-medium text-xs hover:bg-blue-dark hover:scale-110 hover:rounded-lg hover:shadow-xl transition-all duration-300" type="submit">Submit</button>
              <button id="cv-cancel-btn" class="w-full lg:w-[40%] bg-black text-white px-4 py-3 font-outfit font-medium text-xs hover:scale-110 hover:rounded-lg hover:shadow-xl transition-all duration-300">Cancel</button>
          </div>
      </form>
    </div>
  </div>

  <script>
    document.getElementById('cv-button').addEventListener('click', function() {
        document.getElementById('cv-popup').classList.remove('hidden');
    });

    document.getElementById('cv-cancel-btn').addEventListener('click', function() {
        document.getElementById('cv-popup').classList.add('hidden');
    });

    document.getElementById('cv-cancel-btn2').addEventListener('click', function() {
        document.getElementById('cv-popup').classList.add('hidden');
    });

    document.getElementById('cv-submit-btn').addEventListener('click', function(event) {
        event.preventDefault();
        var formData = new FormData(document.getElementById('upload_form'));

        fetch('<?php echo site_url('mail/submit'); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('output').innerText = data.message;
                document.getElementById('upload_form').reset();
                setTimeout(() => document.getElementById('cv-popup').classList.add('hidden'), 2000);
            } else {
                document.getElementById('output').innerText = data.errors || data.message;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('output').innerText = 'An unexpected error occurred.';
        });
    });
  </script>


  <script>
    document.querySelector('.bg-black').addEventListener('click', function() {
      document.getElementById('cv-popup').classList.remove('hidden');
    });

    document.getElementById('close-popup').addEventListener('click', function() {
      document.getElementById('cv-popup').classList.add('hidden');
    });
  </script>

  <!--================FOOTER =================-->
  <?php include_once ('footer.php') ?>
  <script>
    $('.share-btn').on("click", (e) => {
      if (navigator.share) {
        navigator.share({
          title: e.currentTarget.attributes.shareTitle.value,
          url: e.currentTarget.attributes.sharelink.value,
        })
          .then(() => console.log('Successful share'))
          .catch((error) => console.log('Error sharing', error));
      } else {

        var input = document.createElement('input');
        input.setAttribute('value', e.currentTarget.attributes.sharelink.value);
        document.body.appendChild(input);
        input.select();
        var result = document.execCommand('copy');
        document.body.removeChild(input);

      }
    });
    $(document).ready(function () {
      window.history.replaceState('', '', window.location.href)
      $('#upload_form').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
          url: "<?php echo base_url(); ?>admin/careermail",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function (data) {
            if (data == "yes") {
              $('#upload_form')[0].reset();
              $("#msg").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Response sent successfully</strong></div>');
              setTimeout(function () {
                $(".alert").fadeTo(100, 0).slideUp(100, function () {
                  $(this).remove();
                });
              }, 2000);


            } else {
              $("#msg").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Something went wrong!</strong></div>');
              setTimeout(function () {
                $(".alert").fadeTo(100, 0).slideUp(100, function () {
                  $(this).remove();
                });
              }, 2000);
            }
          }
        });

      }
      );
      $('#upload_form1').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
          url: "<?php echo base_url(); ?>admin/careermail",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function (data) {
            if (data == "yes") {
              $('#upload_form')[0].reset();
              $("#msg").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Response sent successfully</strong></div>');
              setTimeout(function () {
                $(".alert").fadeTo(100, 0).slideUp(100, function () {
                  $(this).remove();
                });
              }, 2000);


            } else {
              $("#msg").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Something went wrong!</strong></div>');
              setTimeout(function () {
                $(".alert").fadeTo(100, 0).slideUp(100, function () {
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
  <!--================FOOTER END =================-->
  <?php include_once ('bottomlink.php') ?>
</body>

</html>