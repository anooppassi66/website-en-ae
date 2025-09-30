<!DOCTYPE html>
<html lang="en">

<head>
  <title>Waterandshark: Global Consulting for Business</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="title" content="Waterandshark: Global Consulting for Business">
  <meta name="description" content="Water And Shark- Global Accounting, Consulting, Legal Firm, Business Setup Consultants with more than 10 Years of experience ✔">
  <meta name="robots" content="" />
  <meta name="keywords" content="" />
  <meta property="og:title" content="WaterandShark">
  <meta property="og:type" content="article" />
  <meta property="og:description" content="Welcome to waterandshark">
  <meta property="og:url" content="<?php echo base_url(); ?>">
  <meta property="og:image" content="<?php echo base_url(); ?>assets/img/banner/wns-banner.jpg">
  <meta name="google-site-verification" content="Y5W9AUmRu20dG49hVWRh8NjpbyqCXY9nu8mZsLufm9s" />
  <link rel="canonical" href="<?php echo base_url(); ?>" />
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
  <?php include_once('headlink.php') ?>


</head>
<?php include_once('tawk.php') ?>

<body>
  <div class="lg:sticky top-0 bg-black text-white z-[60]">
    <?php include_once('header-black.php') ?>
  </div>




  <!-- Banner -->
  <div class="w-full overflow-hidden">
    <div class="flex flex-col gap-8 lg:flex-row w-screen py-6 lg:px-16 lg:justify-around bg-black">
      <img src="<?php echo base_url(); ?>assets/images/singapore-formation.avif" class="hidden h-screen object-cover absolute lg:flex top-0" alt="" />
      <div class="h-screen w-screen absolute top-0 lg:bg-black/65"></div>
      <!-- Breadcrumb -->
      <div class="flex p-4 gap-2 lg:px-16 z-20 bg-transparent absolute left-0">
        <a href="<?php echo base_url(); ?>">
          <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Home</button>
        </a>
        <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
        <a href="<?php echo base_url(); ?>services">
          <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Services</button>
        </a>
        <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
        <a href="<?php echo base_url(); ?>services/advisory">
          <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Advisory</button>
        </a>
        <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
        <a href="<?php echo base_url(); ?>services/advisory/global-business-set-up">
          <button class="flex gap-2 items-center font-outfit font-normal text-xs text-gray-500">Global Business Set Up</button>
        </a>
        <img src="<?php echo base_url(); ?>assets/icons/back-arrow-gray.svg" alt="Back" />
        <a href="<?php echo base_url(); ?>services/advisory/business-setup/singapore-company-formation">
          <button class="flex gap-2 items-center font-outfit font-normal text-xs text-white">Singapore Company Formation</button>
        </a>
      </div>
      <div class="flex flex-col gap-8 justify-center items-start z-20 mx-4 mt-16 lg:mt-10">
        <h1 class="text-white font-crimson font-semibold text-2xl lg:text-3xl">Singapore Company Formation</h1>
        <div class="text-white font-outfit font-normal text-sm lg:pb-16">Unlock Your Business Potential in Singapore</div>
      </div>

      <!-- Form -->
      <div class="bg-white my-12 mx-4 px-4 py-6 [box-shadow:_4px_4px_54px_2px_#0000001A] h-fit z-20 lg:p-16">
        <form class="flex flex-col gap-6" id="form" onsubmit="onFormSubmit(event)">
          <h3 class="font-crimson font-semibold text-2.5xl">Our expert will help you expand your business in Singapore.</h3>
          <span class="text-gray-600 font-outfit font-normal text-base">Fill in your details and let our expert get back to you</span>
          <div class="flex flex-col gap-2">
            <label class="font-outright font-medium text-xs" for="name">Name</label>
            <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none" placeholder="Your Name" type="text" name="name" id="name" />
          </div>
          <div class="flex flex-col gap-2">
            <label class="font-outright font-medium text-xs" for="email">Email</label>
            <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none" placeholder="Your Email" type="email" name="email" id="contactEmail" />
          </div>
          <div class="flex flex-col gap-2">
            <label class="font-outright font-medium text-xs" for="contact">Phone number</label>
            <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none" placeholder="Your Phone Number" type="text" name="contact" id="contact" />
            
          </div>
          <button class="mt-6 bg-blue-light text-white shadow-sm py-4 rounded-lg font-montserrat font-semibold text-sm transition-all duration-300 hover:shadow-xl hover:rounded-lg">Schedule a Call</button>
        </form>
        <div id="thanks" class="hidden flex-col gap-12">
          <div class="flex flex-col gap-8 items-center">
            <h2 class="font-montserrat font-bold text-xl">Thank you for contacting us!</h2>
            <span class="font-montserrat font-normal text-sm">We will get back to you within 24hr</span>
          </div>
          <div class="flex justify-center">
            <img src="<?php echo base_url(); ?>assets/images/submitted-check.png" alt="" />
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- <div class="bg-black/65 top-0 z-10 absolute w-screen h-screen"></div> -->

  <!-- Setup -->
  <div class="flex flex-col bg-blue-light text-white gap-8 py-8 z-20 relative lg:py-16 lg:gap-16 lg:px-16">
    <h2 class="font-crimson font-semibold text-2xl text-center lg:text-3xl">Why Setup Business in Singapore?</h2>
    <div class="flex flex-col mx-4 gap-6 lg:grid lg:grid-cols-3">
      <div class="flex flex-col gap-4 text-center border border-white/15 p-4 bg-white/10 lg:p-8 lg:gap-10">
        <div class="flex gap-4 items-center flex-row lg:gap-10">
          <img src="<?php echo base_url(); ?>assets/images/strecofou.avif" alt="" class="w-36 lg:w-48" />
          <h3 class="font-crimson font-bold text-xl text-start">Strong Economic Foundation</h3>
        </div>
        <span class="font-outfit font-normal text-base text-start">Driven by finance, trade, manufacturing; low unemployment, high opportunities.</span>
      </div>
      <div class="flex flex-col gap-4 text-center border border-white/15 p-4 bg-white/10 lg:p-8 lg:gap-10">
        <div class="flex gap-4 items-center flex-row lg:gap-10">
          <img src="<?php echo base_url(); ?>assets/images/attrtax.avif" alt="" class="w-36 lg:w-48" />
          <h3 class="font-crimson font-bold text-xl text-start">Attractive Tax Incentives</h3>
        </div>
        <span class="font-outfit font-normal text-base text-start">Multiple years of tax exemptions and competitive tax rates.</span>
      </div>
      <div class="flex flex-col gap-4 text-center border border-white/15 p-4 bg-white/10 lg:p-8 lg:gap-10">
        <div class="flex gap-4 items-center flex-row lg:gap-10">
          <img src="<?php echo base_url(); ?>assets/images/wcinfra.avif" alt="" class="w-36 lg:w-48" />
          <h3 class="font-crimson font-bold text-xl text-start">World-Class Infrastructure</h3>
        </div>
        <span class="font-outfit font-normal text-base text-start">Efficient transportation systems, modern amenities and cutting-edge technology integration.</span>
      </div>
      <div class="flex flex-col gap-4 text-center border border-white/15 p-4 bg-white/10 lg:p-8 lg:gap-10">
        <div class="flex gap-4 items-center flex-row lg:gap-10">
          <img src="<?php echo base_url(); ?>assets/images/fof.avif" alt="" class="w-36 lg:w-48" />
          <h3 class="font-crimson font-bold text-xl text-start">Foreign Ownership Flexibility</h3>
        </div>
        <span class="font-outfit font-normal text-base text-start">Non-residents can hold 100% ownership in their companies</span>
      </div>
      <div class="flex flex-col gap-4 text-center border border-white/15 p-4 bg-white/10 lg:p-8 lg:gap-10">
        <div class="flex gap-4 items-center flex-row lg:gap-10">
          <img src="<?php echo base_url(); ?>assets/images/tandt.avif" alt="" class="w-36 lg:w-48" />
          <h3 class="font-crimson font-bold text-xl text-start">Trust and Transparency</h3>
        </div>
        <span class="font-outfit font-normal text-base text-start">Corruption-free and transparent business environment.</span>
      </div>
      <div class="flex flex-col gap-4 text-center border border-white/15 p-4 bg-white/10 lg:p-8 lg:gap-10">
        <div class="flex gap-4 items-center flex-row lg:gap-10">
          <img src="<?php echo base_url(); ?>assets/images/strloc.avif" alt="" class="w-36 lg:w-48" />
          <h3 class="font-crimson font-bold text-xl text-start">Strategic Location</h3>
        </div>
        <span class="font-outfit font-normal text-base text-start">Connecting you to all of Asia and the world</span>
      </div>
    </div>
  </div>

  <!-- Why Us -->
  <div class="flex flex-col gap-8 my-8 bg-blue-light/10 p-4 lg:px-32 lg:flex-row lg:py-16 lg:gap-32 lg:my-16">
    <div class="flex flex-col gap-8 basis-1/3">
      <div class="flex gap-10 items-center">
        <div class="bg-blue-light w-2 h-56"></div>
        <h2 class="font-crimson font-semibold text-2.5xl lg:text-3xl">Why us?</h2>
      </div>
      <div class="bg-blue-light p-4 flex flex-col gap-6 text-white lg:p-16">
        <span class="font-crimson font-semibold text-xl">Your Global Expansion Partner: Vast experience in Singapore and 11 countries.</span>
        <span class="font-crimson font-semibold text-xl">Simplify compliance, tailored solutions, proven success.</span>
        <button class="font-outfit font-normal text-base bg-black text-white flex gap-6 items-center py-4 px-12 transition-all duration-300 hover:shadow-xl hover:rounded-lg">Schedule a Consultation <img src="<?php echo base_url(); ?>assets/icons/right-arrow-white.svg" class="w-6" /></button>
      </div>
    </div>
    <div class="flex flex-col gap-6 justify-center basis-2/3">
      <div class="flex flex-col gap-4">
        <h2 class="font-crimson font-bold text-xl lg:text-2xl">Customized solutions for you unique needs.</h2>
        <span class="font-outfit font-light text-sm lg:text-base">At our boutique advisory firm, we excel in delivering unparalleled business advisory services, ranging from assisting startups in setting up their businesses to helping existing businesses expand with strategic guidance tailored to your unique needs.</span>
      </div>
      <div class="flex flex-col gap-4">
        <h2 class="font-crimson font-bold text-xl lg:text-2xl">Award winning international legal and accounting firm.</h2>
        <span class="font-outfit font-light text-sm lg:text-base">Award winning Legal and Accounting firm recognized across 4 continents.</span>
      </div>
      <div class="flex flex-col gap-4">
        <h2 class="font-crimson font-bold text-xl lg:text-2xl">We Value Your Time</h2>
        <span class="font-outfit font-light text-sm lg:text-base">A versatile team of highly skilled professionals and experts from various fields of Tax, Audit, Legal Services and Business Advisory to provide all round assistance for your business needs.</span>
      </div>
    </div>
  </div>

  <!-- Needs -->
  <div class="flex flex-col gap-6 my-8 mx-4 lg:mx-32 lg:my-16">
    <h2 class="font-crimson font-semibold text-2xl lg:text-2.5xl lg:text-center">Let's take care of your Business needs</h2>
    <div class="h-px w-full bg-black/25"></div>
    <div class="grid grid-cols-2 lg:flex gap-8 mx-4 justify-center w-100 overflow-auto">
      <div class="flex flex-shrink-0 flex-col border border-black/15 p-10 justify-center">
        <img src="<?php echo base_url(); ?>assets/logos/airwallex.jpeg" alt="" class="w-full" />
      </div>
      <div class="flex flex-shrink-0 flex-col border border-black/15 p-10 justify-center">
        <img src="<?php echo base_url(); ?>assets/logos/aspire.jpeg" alt="" class="w-full" />
      </div>
      <div class="flex flex-shrink-0 flex-col border border-black/15 p-10 justify-center">
        <img src="<?php echo base_url(); ?>assets/logos/ocbc bank.jpeg" alt="" class="w-full" />
      </div>
      <div class="flex flex-shrink-0 flex-col border border-black/15 p-10 justify-center">
        <img src="<?php echo base_url(); ?>assets/logos/wise.jpeg" alt="" class="w-full" />
      </div>
    </div>
  </div>

  <!-- Registration steps -->
  <div class="flex flex-col gap-12 my-8 px-4 py-6 bg-blue-light lg:flex-row lg:justify-around items-center lg:py-48 lg:px-16">
    <div class="flex flex-col gap-6 text-white">
      <h2 class="font-crimson font-bold text-2.5xl">Register your company in 3 Simple Steps!</h2>
      <button class="font-outfit font-normal w-3/4 text-base bg-black justify-center flex gap-6 items-center py-4 px-12 transition-all duration-300 hover:scale-110 hover:shadow-xl hover:rounded-lg">Schedule a 1:1 call <img src="<?php echo base_url(); ?>assets/icons/right-arrow-white.svg" class="w-6" /></button>
    </div>
    <div class="flex flex-col gap-20 mt-12 lg:flex-row items-center w-full items-stretch">
      <div class="flex flex-col bg-white p-16 items-center gap-16 w-full text-center lg:py-16">
        <div class="w-16 h-16 bg-black flex rounded-full flex justify-center static mt-[-6rem] lg:mt-[-6rem]">
          <img src="<?php echo base_url(); ?>assets/icons/search.svg" alt="" />
        </div>
        <h2 class="font-outfit font-bold text-4xl">1</h2>
        <span class="font-outfit font-medium text-base">KYC and Due Diligence</span>
      </div>
      <div class="flex flex-col bg-white p-16 items-center gap-16 w-full text-center lg:py-16">
        <div class="w-16 h-16 bg-black flex rounded-full flex justify-center static mt-[-6rem] lg:mt-[-6rem]">
          <img src="<?php echo base_url(); ?>assets/icons/doc.svg" alt="" />
        </div>
        <h2 class="font-outfit font-bold text-4xl">2</h2>
        <span class="font-outfit font-medium text-base">Submission of the documents</span>
      </div>
      <div class="flex flex-col bg-white p-16 items-center gap-16 w-full text-center lg:py-16">
        <div class="w-16 h-16 bg-black flex rounded-full flex justify-center static mt-[-6rem] lg:mt-[-6rem]">
          <img src="<?php echo base_url(); ?>assets/icons/approval.svg" alt="" />
        </div>
        <h2 class="font-outfit font-bold text-4xl">3</h2>
        <span class="font-outfit font-medium text-base">Registration and Approval</span>
      </div>
    </div>
  </div>

  <!-- Packages -->
  <div class="flex flex-col gap-8 my-8 mx-4 lg:mx-24 lg:my-16">
    <h2 class="font-crimson font-semibold text-2xl lg:text-3xl lg:text-center">Singapore Company Formation Packages</h2>
    <div class="bg-black/25 h-px"></div>
    <div class="flex flex-col gap-6 lg:flex-row lg:justify-center w-full">
      <div class="flex flex-col border border-gray-800 shadow-md">
        <div class="flex flex-col gap-6 items-center p-6 lg:p-12">
          <h3 class="font-outfit font-semibold text-base text-blue-light lg:text-base">Incorporation BASIC</h3>
          <h2 class="font-crimson font-semibold text-2xl text-gray-700 lg:text-2xl">USD 2,999</h2>
          <span class="font-outfit font-light text-sm text-gray-600 lg:text-sm">&nbsp;</span>

          <div class="flex flex-col gap-4 w-full">
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Company Formation</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Corporate Secretarial Service (1 Year) (Limited)</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Registered Address (1 Year)</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Resident Director Service (1 Year)</span>
            </div>
          </div>
        </div>
        <div style="flex:1;"></div>
        <div class="bg-gray-50 flex p-8">
          <button class="bg-blue-light w-full text-white shadow-sm py-4 font-outfit font-semibold text-sm transition-all duration-300 hover:shadow-xl hover:rounded-lg">Request a Quote</button>
        </div>
      </div>
      <div class="flex flex-col border border-gray-800 shadow-md">
        <div class="flex flex-col gap-6 items-center p-6 lg:p-12">
          <h3 class="font-outfit font-semibold text-base text-blue-light lg:text-base">Incorporation PRO</h3>
          <h2 class="font-crimson font-semibold text-2xl text-gray-700 lg:text-2xl">USD 3,999</h2>
          <span class="font-outfit font-light text-sm text-gray-600 lg:text-sm">Recommended</span>
          <div class="flex flex-col gap-4 w-full">
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Company Formation</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Corporate Secretarial Service (1 Year) (Limited)</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Registered Address (1 Year)</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Resident Director Service (1 Year)</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Corppass Registration</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Complimentary Business Bank Account</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Employment Pass Consulting</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Basic tax advisory</span>
            </div>
          </div>
        </div>
        <div style="flex:1;"></div>

        <div class="bg-gray-50 flex p-8">
          <button class="bg-blue-light w-full text-white shadow-sm py-4 font-outfit font-semibold text-sm transition-all duration-300 hover:shadow-xl hover:rounded-lg">Request a Quote</button>
        </div>
      </div>
      <div class="flex flex-col border border-gray-800 shadow-md">
        <div class="flex flex-col gap-6 items-center p-6 lg:p-12">
          <h3 class="font-outfit font-semibold text-base text-blue-light lg:text-base">Incorporation Pro+</h3>
          <h2 class="font-crimson font-semibold text-2xl text-gray-700 lg:text-2xl"> USD 5,499</h2>
          <span class="font-outfit font-light text-sm text-gray-600 lg:text-sm">&nbsp;</span>
          <div class="flex flex-col gap-4 w-full">
          <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Company Formation</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Corporate Secretarial Service (1 Year) (Limited)</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Registered Address (1 Year)</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Resident Director Service (1 Year)</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Corppass Registration</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Complimentary Business Bank Account</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Employment Pass Consulting</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Personalized Tax Consultation with Sr. Consultant / Partner</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Business Structuring Advisory</span>
            </div>
            <div class="flex gap-4 items-start">
              <div class="bg-blue-dark/20 w-6 h-6 rounded-full flex justify-center">
                <img src="<?php echo base_url(); ?>assets/icons/check.svg" class="w-4" alt="" />
              </div>
              <span class="font-outfit font-light text-sm">Basic ODI Advisory</span>
            </div>
          </div>
        </div>
        <div style="flex:1;"></div>

        <div class="bg-gray-50 flex p-8">
          <button class="bg-blue-light w-full text-white shadow-sm py-4 font-outfit font-semibold text-sm transition-all duration-300 hover:shadow-xl hover:rounded-lg">Request a Quote</button>
        </div>
      </div>
    </div>
  </div>

  <!-- FAQs -->
  <div class="bg-black text-white px-4 py-6 mt-8 flex flex-col gap-6 items-center lg:flex-row lg:px-24 lg:py-16 lg:gap-24">
    <div class="flex flex-col gap-6 basis-1/2">
      <!-- <h3 class="font-epilogue font-semibold text-sm">FAQ</h3> -->
      <h2 class="font-crimson font-bold text-2xl lg:text-2.5xl">Frequently Asked Questions</h2>
      <span class="font-epilogue font-light text-sm text-white/65">A digital agency is a business you hire to outsource your digital marketing efforts, instead of handling in-house.</span>
      <button class="bg-blue-light w-full text-white shadow-sm py-4 font-outfit text-sm transition-all duration-300 hover:shadow-xl hover:rounded-lg font-normal flex gap-6 items-center justify-center max-w-96">Schedule a 1:1 Call<img src="<?php echo base_url(); ?>assets/icons/right-arrow-white.svg" class="w-6" /></button>
    </div>

    <div class="flex flex-col w-full basis-1/2">
      <div class="hidden bg-black p-8 border border-gray-900 text-white justify-between" id="faq1Static">
        <h3 class="font-crimson font-semibold text-base lg:text-xl">Is it compulsory to have a Local Resident Director?</h3>
        <img class="cursor-pointer" src="<?php echo base_url(); ?>assets/icons/down.svg" alt="" data-trigger="expand" data-id="faq1" />
      </div>
      <div class="flex flex-col gap-6 bg-white p-8 border border-gray-900 text-black" id="faq1">
        <div class="flex justify-between">
          <h3 class="font-crimson font-semibold text-base lg:text-xl text-gray-350">Is it compulsory to have a Local Resident Director?</h3>
          <img class="cursor-pointer" src="<?php echo base_url(); ?>assets/icons/up.svg" alt="" data-trigger="collapse" data-id="faq1" />
        </div>
        <span class="text-gray-350/65 font-outfit font-light text-sm">Yes, as per Singapore Law it is mandatory for foreign expats to have a local resident director in their business.</span>
      </div>
      <div class="flex bg-black p-8 border border-gray-900 text-white justify-between" id="faq2Static">
        <h3 class="font-crimson font-semibold text-base lg:text-xl">Is it compulsory to have a Singapore Local Address?</h3>
        <img class="cursor-pointer" src="<?php echo base_url(); ?>assets/icons/down.svg" alt="" data-trigger="expand" data-id="faq2" />
      </div>
      <div class="hidden flex-col gap-6 bg-white p-8 border border-gray-900 text-black" id="faq2">
        <div class="flex justify-between">
          <h3 class="font-crimson font-semibold text-base lg:text-xl text-gray-350">Is it compulsory to have a Singapore Local Address?</h3>
          <img class="cursor-pointer" src="<?php echo base_url(); ?>assets/icons/up.svg" alt="" data-trigger="collapse" data-id="faq2" />
        </div>
        <span class="text-gray-350/65 font-outfit font-light text-sm">Yes, All Singapore companies should have a local registered address for their  company.</span>
      </div>
      <div class="flex bg-black p-8 border border-gray-900 text-white justify-between" id="faq3Static">
        <h3 class="font-crimson font-semibold text-base lg:text-xl">What else would I need?</h3>
        <img class="cursor-pointer" src="<?php echo base_url(); ?>assets/icons/down.svg" alt="" data-trigger="expand" data-id="faq3" />
      </div>
      <div class="hidden flex-col gap-6 bg-white p-8 border border-gray-900 text-black" id="faq3">
        <div class="flex justify-between">
          <h3 class="font-crimson font-semibold text-base lg:text-xl text-gray-350">What else would I need?</h3>
          <img class="cursor-pointer" src="<?php echo base_url(); ?>assets/icons/up.svg" alt="" data-trigger="collapse" data-id="faq3" />
        </div>
        <span class="text-gray-350/65 font-outfit font-light text-sm">All Singapore Companies are compulsorily required to appoint a Corporate Secretary, but do not worry, Water and Shark will provide you with a Corporate Secretary for your Singapore Company!</span>
      </div>
      <div class="flex bg-black p-8 border border-gray-900 text-white justify-between" id="faq4Static">
        <h3 class="font-crimson font-semibold text-base lg:text-xl">What is the timeline?</h3>
        <img class="cursor-pointer" src="<?php echo base_url(); ?>assets/icons/down.svg" alt="" data-trigger="expand" data-id="faq4" />
      </div>
      <div class="hidden flex-col gap-6 bg-white p-8 border border-gray-900 text-black" id="faq4">
        <div class="flex justify-between">
          <h3 class="font-crimson font-semibold text-base lg:text-xl text-gray-350">What is the timeline?</h3>
          <img class="cursor-pointer" src="<?php echo base_url(); ?>assets/icons/up.svg" alt="" data-trigger="collapse" data-id="faq4" />
        </div>
        <span class="text-gray-350/65 font-outfit font-light text-sm">We can incorporate your Company in just 24hrs through our extremely talented and efficient team.</span>
      </div>
    </div>
  </div>

  <!-- Exit form -->
  <div class="bg-blue-light px-4 flex flex-col py-8 gap-6 lg:flex-row lg:p-16 lg:gap-12 items-center">
    <h2 class="font-crimson font-semibold text-white text-xl lg:text-2xl basis-2/3">With our Premier Singapore Company Formation services! Unlock a world of lucrative business opportunities in one of the most vibrant and dynamic markets on the globe.</h2>
    <div class="bg-white px-4 py-6 [box-shadow:_4px_4px_54px_2px_#0000001A] basis-1/3 lg:p-16">
      <form class="flex flex-col gap-6" id="exitForm" onsubmit="onFormSubmit(event)">
        <h3 class="font-crimson font-semibold text-2.5xl">Our expert will help you expand your business in Singapore.</h3>
        <span class="text-gray-600 font-outfit font-normal text-base">Fill in your details and let our expert get back to you</span>
        <div class="flex flex-col gap-2">
          <label class="font-outright font-medium text-xs" for="name">Name</label>
          <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none" placeholder="Your Name" type="text" name="name" id="exitName" />
        </div>
        <div class="flex flex-col gap-2">
          <label class="font-outright font-medium text-xs" for="email">Email</label>
          <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none" placeholder="Your Email" type="email" name="email" id="exitContactEmail" />
        </div>
        <div class="flex flex-col gap-2">
          <label class="font-outright font-medium text-xs" for="contact">Phone number</label>
          <input class="bg-white rounded-md px-4 py-3 border border-gray-250 shadow-sm font-outright font-normal text-sm text-gray-600 placeholder:text-gray-600 focus:outline-none" placeholder="Your Phone Number" type="text" name="contact" id="exitContact" />
          
        </div>
        <button class="mt-6 bg-blue-light text-white shadow-sm py-4 rounded-lg font-montserrat font-semibold text-sm transition-all duration-300 hover:shadow-xl hover:rounded-lg">Schedule a Call</button>
      </form>
      <div id="thanks" class="hidden flex-col gap-12">
        <div class="flex flex-col gap-8 items-center">
          <h2 class="font-montserrat font-bold text-xl">Thank you for contacting us!</h2>
          <span class="font-montserrat font-normal text-sm">We will get back to you within 24hr</span>
        </div>
        <div class="flex justify-center">
          <img src="<?php echo base_url(); ?>assets/images/submitted-check.png" alt="" />
        </div>
      </div>
    </div>
  </div>
  <!-- INDEX END -->
  <?php include_once('footer.php') ?>


  <?php include_once('bottomlink.php') ?>
</body>

</html>