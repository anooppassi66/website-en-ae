<!DOCTYPE html>
<html lang="en">

<head>
    <title>Water & Shark, Excellence in Every Step, Globally</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="Waterandshark: Global Consulting for Business">
    <meta name="description"
        content="Water And Shark- Global Accounting, Consulting, Legal Firm, Business Setup Consultants with more than 10 Years of experience ✔">
    <meta name="robots" content="" />
    <meta name="keywords" content="" />
    <meta property="og:title" content="WaterandShark">
    <meta property="og:type" content="article" />
    <meta property="og:description" content="Welcome to waterandshark">
    <meta property="og:url" content="<?php echo base_url(); ?>">
    <meta property="og:image" content="<?php echo base_url(); ?>assets/img/banner/wns-banner.jpg">
    <meta name="google-site-verification" content="Y5W9AUmRu20dG49hVWRh8NjpbyqCXY9nu8mZsLufm9s" />
    <link rel="canonical" href="<?php echo base_url(); ?>" />
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@500&display=swap" rel="stylesheet">
    
    <style>
        .carousel-inner .active {
            animation: grow 4s linear forwards;
            opacity: 1;
        }

        @keyframes grow {

            0%,
            20% {
                transform: scale(1);
            }

            75%,
            100% {
                transform: scale(1.15);
            }
        }

        /* Add any custom CSS styles here */
        .banner {
            background-image: url(<?php echo base_url(); ?>assets/img/banner/wns-banner2.jpg);
            background-size: cover;
            color: #ffffff;
            text-align: right;
            padding-top: 100px;
            height: 100vh;
        }



        .banner h1 {
          font-family: 'Crimson Text', Georgia, Times, 'Times New Roman', serif;
    font-weight: 500;
    font-size: 32px;
    margin: 0 auto 20px;
    display: inline-block;
    /* background: #c3c3c31c; */
    padding: 0 20px;
}

        .banner p {
            font-size: 18px;
            margin: 0 auto 20px;
            display: inline-block;
            /* background: #c3c3c31c; */
            padding: 0 20px;
        }

        .cta-button,
        .cta-button:hover {
            display: inline-block;
            background-color: #01010145;
            color: #ffffffbd !important;
            padding: 10px 50px;
            text-decoration: none !important;
            font-size: 14px;
            border-radius: 5px;
            margin: 0 20px;
            border-style: solid;

        }

        .cta-button:hover {
            background-color: #010101;
        }

        .banner-container {
            display: flex;
            height: 100%;
            flex-direction: row;
        }

        .first-quarter {
            flex: 4;
            background-color: #1142617a;
            padding: 20px;
            vertical-align: middle;
            text-align: center;
            align-items: center;
            display: inherit;
            text-align: left;
        }

        .other-section {
            flex: 8;
            display: flex;
            flex-wrap: wrap;
        }

        .services-container1 {
            flex: 8;
            display: flex;
            flex-wrap: wrap;
        }

        .box {
            flex-basis: 25%;
            height: 200px;
            box-sizing: border-box;
            border: 1px solid black;
        }

        .home-about-section {
            background-color: #fff;
        }

        .about-header {
            text-align: center;
            margin-top: 45px;
            padding: 20px;
            background-color: #fff;
        }

        .about-container p {
            color: #000;
            text-align: center;
            padding: 10px 45px;
        }

        .cta-button-about,
        .cta-button-about:hover {
            display: block;
            width: 200px;
            background-color: #fff;
            color: #0079c1 !important;
            padding: 10px 50px;
            text-decoration: none !important;
            font-size: 14px;
            border-radius: 5px;
            margin: 0 auto 30px;
            border-style: solid;
            text-align: center;
            border-color: #0079c1;
        }

        .cta-button-about:hover {
            background-color: #eaeaea;
        }

        #home-about {
            height: auto !important;
        }

        .services-header {
            text-align: center;
            margin-top: 45px;
            padding: 20px;
            background-color: #fff;
        }

        .services-container {
            display: flex;
            flex-wrap: wrap;
        }

        .services-column {
            width: 25%;
            padding: 0 45px 45px;
            background-color: #fff;
        }

        @media (max-width: 767px) {
            .services-column {
                width: 100%;
            }
        }

        .services-image {
            width: auto;
            display: block;
            margin: 20px auto;
            max-width: 100%;
            height: 35px;
            filter: invert(30%) sepia(72%) saturate(1146%) hue-rotate(171deg) brightness(107%) contrast(108%);
        }

        .services-text {
            text-align: center;
            margin-top: 10px;
        }

        .services-subtitle {
            font-size: 1.2rem;
            margin-bottom: 40px;
        }

        .services-subcontent {
            text-align: justify;
        }

        .cta-button-services,
        .cta-button-services:hover {
            display: block;
            width: 200px;
            padding: 10px 50px;
            text-decoration: none !important;
            font-size: 14px;
            border-radius: 5px;
            margin: 0 auto;
            border-style: solid;
            text-align: center;
            background-color: #fff;
            color: #0079c1 !important;
            border-color: #0079c1;
        }

        .cta-button-services:hover {
            background-color: #eaeaea;
        }

        .services-more {
            background: #fff;
            color: #fff;
            padding: 10px 0px 30px;
            display: flex;
            width: 100%;
        }

        /* */

        .cta-button-industries,
        .cta-button-industries:hover {
            display: block;
            width: 200px;
            background-color: #333333;
            color: #ffffffbd !important;
            padding: 10px 50px;
            text-decoration: none !important;
            font-size: 14px;
            border-radius: 5px;
            margin: 0 auto;
            border-style: solid;
            text-align: center;
        }

        .cta-button-industries:hover {
            background-color: #7a7f82;
        }

        .industries-more {
            background: #333333;
            color: #fff;
            padding: 10px 0px 30px;
            display: flex;
            width: 100%;
        }

        .industries-header {
            text-align: center;
            width: 100%;
            margin-top: 45px;
            padding: 45px 20px 20px;
            color: #fff;
            background-color: #333333;
        }

        .industries-header h2 {
            color: #fff;
        }

        .industries-container {
            flex: 1;
            display: flex;
            flex-wrap: wrap;
            margin: 0;
            ;
            background-color: #333333;
        }

        .industries-image {
            flex: 1;
            background-image: url(<?php echo base_url(); ?>assets/img/industries/industries.jpg);
            background-size: cover;
            background-position: right;
        }

        .industries-container a {
            text-decoration: none;
            color: inherit;
        }

        .industries-column {
            width: 50%;
            padding: 0 45px 45px;
            color: #fff;
            background-color: #333333;
            text-decoration: none !important;
        }

        @media (max-width: 767px) {
            .industries-column {
                width: 100%;
            }

            .industries-image {
                display: none;
            }

            .industries-more>div:first-child {
                display: none;
            }
        }

        .industries-icon {
            width: auto;
            display: block;
            margin: 20px auto;
            max-width: 100%;
            height: 35px;
            filter: invert(100%) sepia(0%) saturate(7486%) hue-rotate(23deg) brightness(108%) contrast(103%);
        }

        .industries-text {
            text-align: center;
            margin-top: 10px;
            color: #fff;
        }

        .industries-subtitle {
            font-size: 1.2rem;
            margin-bottom: 40px;
            color: #fff;
        }

        .industries-subcontent {
            text-align: justify;
        }

        /* */

        @media (max-width: 600px) {
            .box {
                flex-basis: 100%;
            }

            .banner-container {
                flex-direction: column;
                ;
            }
        }

        @media only screen and (max-width: 992px) {

            .banner {
                background-image: url(<?php echo base_url(); ?>assets/img/banner/wns-banner2.jpg);
                background-size: cover;
                color: #ffffff;
                text-align: right;
                padding-top: 70px;
                height: 100vh;
            }

            .first-quarter {
                flex: 1;
                text-align: center;
            }

            .other-section {
                display: none;
            }

            .first-quarter>div:first-child {
                display: none;
            }

        }
    </style>
    <?php include_once ('headlink.php') ?>


</head>
<?php include_once ('tawk.php') ?>
<body>
    <div
        class="lg:sticky top-0 bg-blue-light text-white z-[60]">

        <?php include_once ('header-blue.php') ?>
        <!-- INDEX -->
    </div>

    <div class="flex flex-col lg:py-16 bg-gradient-to-b from-blue-light to-blue-dark text-white lg:max-h-[calc(100vh-5rem)] 2xl:max-h-[75vh] lg:overflow-y-visible">
      <!-- Banner -->
      <div class="flex flex-col h-full px-4 lg:flex-row lg:pl-16 lg:pr-0">
        <div class="basis-1/3 pt-8 lg:basis-1/2 lg:flex lg:flex-col lg:gap-8">
        <h1 class="font-['Crimson_Text']text-2xl font-medium lg:text-4xl 2xl:pt-20">
            Excellence in Every Step, Globally
          </h1>
          <h3 class="mt-4 font-outfit text-lg font-normal lg:mt-0 ">Wherever you go, we will lead the way</h3>
          <a href="<?php echo base_url(); ?>about" class="hidden bg-white text-center text-blue-light mt-4 py-4 px-8 w-fit lg:block transition-all duration-300 hover:scale-110 hover:shadow-xl text-sm font-bold"> Read More</a>
        </div>

        <!-- Banner Images -->
        <div class="image basis-2/3 mt-5 flex flex-col">
          <img class="z-2 w-[90%] ml-[5%]" height="100%" src="assets/images/singapore/home-header-2nd.jpg" alt="" />
          <img class="mt-[-4rem] z-1 lg:mt-[-12rem]" width="60%" src="assets/images/singapore/home-header-1st.jpg" alt="" />
          <img class="mt-[-7rem] z-1 ml-[50%] lg:mt-[-20rem]" width="50%" src="assets/images/singapore/home-header-3rd.jpg" alt="" />
        </div>
      </div>

      <!-- More button -->
      <div class="flex flex-none mb-8 mt-12 lg:mt-0 lg:hidden">
        <a href="#details" class="bg-white text-center text-blue-light w-full mx-4 py-4"> Read More</a>
      </div>
    </div>

    <!-- Details -->
    <div id="details" class="lg:mt-16">
      <!-- Card sections -->
      <section class="py-8 px-4 lg:px-16">
        <h2 class="text-[38px] font-normal font-['Crimson_Text'] lg:font-['Crimson_Text'] lg:text-[38px]">
        Premier Global Excellence, Leading Every Step
        </h2>
        <div class="flex">
          <div class="lg:basis-1/2"></div>
          <h5 class="font-outfit text-sm font-normal py-4 lg:text-xl lg:basis-1/2 lg:mt-4">
            Empowering businesses of all Caliber to become global leaders, using a dynamic and innovative approach. With a rich legacy of leadership and expertise, we craft bespoke strategies for investors and entrepreneurs to reduce tax burdens, protect assets, and facilitate global expansion. Wherever you go, we lead the way.
          </h5>
        </div>
      </section>

      <section class="py-8 px-4 bg-gray-100 lg:pl-0 lg:pr-0 lg:py-0 sticky top-0 z-10 lg:relative">
        <div class="grid grid-cols-1 justify-items-center lg:grid-cols-2">
          <div class="flex flex-col justify-center items-center lg:mx-16">
            <h2 class="text-2xl font-bold ont-['Crimson_Text'] lg:font-['Crimson_Text'] ">
              Advisory
            </h2>
            <div class="font-outfit text-sm font-normal mt-6">The right advisors can elevate your business to new heights. With hands-on experience across more than 15 jurisdictions, our advisory team transforms your vision into reality.</div>
            <a href="<?php echo base_url(); ?>services/advisory"><button class="mt-6 w-fit py-2 flex items-center gap-4 lg:gap-8 px-16 rounded-lg hover:shadow-lg text-blue-light cursor-pointer group transition-all duration-300 hover:bg-blue-light hover:text-white hover:scale-110 hover:shadow-lg group"><span>View More</span><img src="assets/icons/right-arrow.svg" class="inline w-4 group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]" /></button></a>
          </div>
          <img class="mt-6 lg:mt-0" src="assets/images/home-header-advisory.jpg" alt="" />
        </div>
      </section>

      <section class="py-8 px-4 bg-gray-100 lg:pl-0 lg:pr-0 lg:py-0 sticky top-0 z-20 lg:relative">
        <div class="grid grid-cols-1 justify-items-center lg:grid-cols-2">
          <div class="flex flex-col justify-center items-center lg:order-last lg:mx-16">
            <h2 class="text-2xl font-bold ont-['Crimson_Text'] lg:font-['Crimson_Text']">
              Audit & Assurance
            </h2>
            <div class="font-outfit text-sm font-normal mt-6">Our Audit and Assurance services utilize cutting-edge technology and deep expertise to deliver high-quality, insightful audits. We ensure integrity, independence, and innovation, reshaping the audit process for exceptional outcomes.</div>
            <a href="<?php echo base_url(); ?>services/audit-and-assurance" class="mt-6 w-fit py-2 flex items-center gap-4 lg:gap-8 px-16 rounded-lg hover:shadow-lg text-blue-light cursor-pointer group transition-all duration-300 hover:bg-blue-light hover:text-white hover:scale-110 hover:shadow-lg group"><span>View More</span><img src="assets/icons/right-arrow.svg" class="inline w-4 group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]" /></a>
          </div>
          <img class="mt-6 lg:mt-0 lg:order-2" src="assets/images/home-header-audit.jpg" alt="" />
        </div>
      </section>

      <section class="py-8 px-4 bg-gray-100 lg:pl-0 lg:pr-0 lg:py-0 sticky top-0 z-30 lg:relative">
        <div class="grid grid-cols-1 justify-items-center lg:grid-cols-2">
          <div class="flex flex-col justify-center items-center lg:mx-16">
            <h2 class="text-2xl font-bold ont-['Crimson_Text'] lg:font-['Crimson_Text']">
              Tax
            </h2>
            <div class="font-outfit text-sm font-normal mt-6">The emergence of innovation worldwide leads to tax and regularity complexities and economic risk. We help you simplify the tax complexities and enable you to manage your taxes transparently and ethically.
</div>
            <a  class="mt-6 w-fit py-2 flex items-center gap-4 lg:gap-8 px-16 rounded-lg hover:shadow-lg text-blue-light cursor-pointer group transition-all duration-300 hover:bg-blue-light hover:text-white hover:scale-110 hover:shadow-lg group"><span>View More</span><img src="assets/icons/right-arrow.svg" class="inline w-4 group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]" /></a>
          </div>
          <img class="mt-6 lg:mt-0" src="assets/images/home-header-tax.jpg" alt="" />
        </div>
      </section>

      <section class="py-8 px-4 bg-gray-100 lg:pl-0 lg:pr-0 lg:py-0 sticky top-0 z-40 lg:relative">
        <div class="grid grid-cols-1 justify-items-center lg:grid-cols-2">
          <div class="flex flex-col justify-center items-center lg:order-last lg:mx-16">
            <h2 class="text-2xl font-bold ont-['Crimson_Text'] lg:font-['Crimson_Text']">
              Legal
            </h2>
            <div class="font-outfit text-sm font-normal mt-6">Traverse the legal landscape of global jurisdictions with the guidance of our legal professionals. We believe safeguarding your interest today helps build a better tomorrow.</div>
            <a href="<?php echo base_url(); ?>services/legal" class="mt-6 w-fit py-2 flex items-center gap-4 lg:gap-8 px-16 rounded-lg hover:shadow-lg text-blue-light cursor-pointer group transition-all duration-300 hover:bg-blue-light hover:text-white hover:scale-110 hover:shadow-lg group"><span>View More</span><img src="assets/icons/right-arrow.svg" class="inline w-4 group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]" /></a>
          </div>
          <img class="mt-6 lg:mt-0 lg:order-2" src="assets/images/home-header-legal.jpg" alt="" />
        </div>
      </section>
    </div>

    <h2 class="text-[38px] font-normal font-['Crimson_Text'] lg:font-['Crimson_Text'] lg:text-[38px] my-8 mx-4 text-center">Transform your business with the unrivalled expertise in 20+ industries</h2>

    <!-- Services -->
    <div class="flex flex-col gap-4 mx-4 lg:mx-16 lg:flex-row lg:gap-8">
      <!-- Card -->
      <div class="border border-gray-200 grid p-4 h-[calc(100%_-_2rem)] overflow-hidden lg:p-8">
        <div class="flex flex-none gap-4 items-center">
          <div class="bg-blue-light w-16 h-16 flex items-center justify-center">
            <img src="assets/logos/tech.svg" width="50%" alt="Tech" />
          </div>
          <div class="flex items-center font-crimson font-bold text-xl mt-3"><span>Technology</span></div>
        </div>
        <div class="mt-4">Whether you have a single, specific need or require comprehensive service on a worldwide scale, we bring you the knowledge, experience, and resources to help you meet your goals.</div>
        <div class="border border-black transition-all duration-300 hover:scale-110 hover:shadow-xl hover:bg-blue-light hover:text-white hover:font-bold rounded-full w-32 h-32 static flex justify-self-end translate-x-16 translate-y-16 cursor-pointer hover:border-none">
          <a href="<?php echo base_url(); ?>industries/technology" class="translate-x-10 translate-y-12"><span class="translate-x-10 translate-y-12">View</span></a>
        </div>
      </div>

      <!-- Card -->
      <div class="border border-gray-200 grid p-4 h-[calc(100%_-_2rem)] overflow-hidden lg:p-8">
        <div class="flex flex-none gap-4 items-center">
          <div class="bg-blue-light w-16 h-16 flex items-center justify-center">
            <img src="assets/logos/real-estate.svg" width="50%" alt="Real Estate" />
          </div>
          <div class="flex items-center font-crimson font-bold text-xl mt-3"><span>Real Estate</span></div>
        </div>
        <div class="mt-4">Whether you have a single, specific need or require comprehensive service on a worldwide scale, we bring you the knowledge, experience, and resources to help you meet your goals.</div>
        <div class="border border-black transition-all duration-300 hover:scale-110 hover:shadow-xl hover:bg-blue-light hover:text-white hover:font-bold rounded-full w-32 h-32 static flex justify-self-end translate-x-16 translate-y-16 cursor-pointer hover:border-none">
          <a href="<?php echo base_url(); ?>industries/real-estate" class="translate-x-10 translate-y-12"><span class="translate-x-10 translate-y-12">View</span></a>
        </div>
      </div>

      <!-- Card -->
      <div class="border border-gray-200 grid p-4 h-[calc(100%_-_2rem)] overflow-hidden lg:p-8">
        <div class="flex flex-none gap-4 items-center">
          <div class="bg-blue-light w-16 h-16 flex items-center justify-center">
            <img src="assets/logos/tech.svg" width="50%" alt="Private Equity" />
          </div>
          <div class="flex items-center font-crimson font-bold text-xl mt-3"><span>Private Equity</span></div>
        </div>
        <div class="mt-4">Whether you have a single, specific need or require comprehensive service on a worldwide scale, we bring you the knowledge, experience, and resources to help you meet your goals.</div>
        <div class="border border-black transition-all duration-300 hover:scale-110 hover:shadow-xl hover:bg-blue-light hover:text-white hover:font-bold rounded-full w-32 h-32 static flex justify-self-end translate-x-16 translate-y-16 cursor-pointer hover:border-none">
          <a href="<?php echo base_url(); ?>industries/private-equity" class="translate-x-10 translate-y-12"><span class="translate-x-10 translate-y-12">View</span></a>
        </div>
      </div>
    </div>
    <div class="flex justify-end">
    <a href="<?php echo base_url(); ?>industries" class=" mt-6 mr-20 w-fit py-2 flex items-center gap-4 lg:gap-8 px-16 rounded-lg hover:shadow-lg text-blue-light cursor-pointer group transition-all duration-300 hover:bg-blue-light hover:text-white hover:scale-110 hover:shadow-lg group">View all Industries <img src="assets/icons/right-arrow.svg" class="inline w-4 group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]" /></a>
</div>


    <!-- About Us Mobile-->
    <div class="bg-blue-light flex flex-col mt-16 text-white px-4 py-16 lg:hidden">
      <div class="image basis-2/4 flex">
        <!-- <img class="w-[30%] z-0 mt-[25%]" src="assets/images/Who-We-Are-1.jpg" alt="" />
        <img class="w-[50%] z-1 ml-[-5%] h-[75%]" src="assets/images/about-us-2.jpeg" alt="" />
        <img class="w-[30%] z-0 mt-[25%] ml-[-5%]" src="assets/images/Who-We-Are-1.jpg" alt="" /> -->
      </div>
      <div class="image basis-1/4 text-center">
        
      <h2 class="text-[38px] font-normal font-['Crimson_Text'] lg:font-['Crimson_Text'] lg:text-[38px]">Who we are ?</h2>
        <h3 class="font-outfit text-sm font-normal mt-4">A visionary firm leaping the geographical bounds of the corporate world to enable businesses
to reach their true potential.</h3>
      </div>

      <!-- More button -->
      <div class="flex flex-none my-8 justify-center">
        <a href="#details" class="bg-white text-blue-light font-outfit font-semibold text-sm py-4 px-16"> Discover More</a>
      </div>
    </div>

    <!-- About us Desktop -->
    <div class="hidden bg-blue-light mt-16 text-white w-full px-16 py-8 lg:flex gap-8">
      <div class="image basis-1/4 grid grid-flow-row">
        <!-- <img class="z-1 pr-20" src="assets/images/Who-We-Are-1.jpg" alt="" />
        <img class="z-0 h-60 justify-self-end mr-[-1rem] mt-[-2rem]" src="assets/images/Who-We-Are-2.jpg" alt="" /> -->
      </div>

      <div class="image basis-2/4 text-center flex flex-col lg:gap-7">
        <h2 class="text-[38px] font-normal font-['Crimson_Text'] lg:font-['Crimson_Text'] lg:text-[38px]">Who we are ?</h2>
        <h3 class="font-outfit text-sm font-normal mt-4 lg:text-base">A visionary firm leaping the geographical bounds of the corporate world to enable businesses
to reach their true potential.</h3>

        <!-- More button -->
        <div class="flex flex-none my-8 justify-center">
        <a href="<?php echo base_url(); ?>about" class="hidden bg-white text-center text-blue-light mt-4 py-4 px-8 w-fit lg:block transition-all duration-300 hover:scale-110 hover:shadow-xl text-sm font-bold"> Read More</a>
</div>
      </div>

      <div class="image basis-1/4 grid grid-flow-row">
        <!-- <img class="z-1 pl-20" src="assets/images/Who-We-Are-3.jpg" alt="" />
        <img class="z-0 h-60 ml-[-1rem] mt-[-2rem]" src="assets/images/Who-We-Are-4.jpg" alt="" /> -->
      </div>
    </div>

    <!-- INDEX END -->
    <?php include_once ('footer.php') ?>


    <?php include_once ('bottomlink.php') ?>
</body>

</html>