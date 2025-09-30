<!DOCTYPE html>
<html lang="en">

<head>
  <?php include_once('headlink.php')?>
<style>
    #slider .carousel-caption-left h1 {
        opacity:0;
    }
</style>
</head>

<body>
   <?php include_once('header.php')?>

    <!--================SLIDER =================-->
    <section id="slider">
        <div id="demo" class="carousel slide carousel-fade" data-ride="carousel" data-interval="3000">
            <ul class="carousel-indicators">
                <li data-target="#demo" data-slide-to="0" class="active"></li>
                <li data-target="#demo" data-slide-to="1"></li>
                <li data-target="#demo" data-slide-to="2"></li>
                <li data-target="#demo" data-slide-to="3"></li>
            </ul>
            <div class="carousel-inner">
                <div class="carousel-item active" style="background-image:url(<?php echo base_url(); ?>assets/img/banner/usa/us-banner-01.jpg);">
                    <div class="carousel-caption-left">
                        <h1>Lorem Ipsum is simply dummy text</h1>
                        <a href="#"><button>Know more</button></a>
                    </div>
                </div>
                <div class="carousel-item" style="background-image: url(<?php echo base_url(); ?>assets/img/banner/usa/us-banner-02.jpg);">

                    <div class="carousel-caption-right">
                        <h1>Lorem Ipsum is simply dummy text</h1>
                        <a href="#"><button>Know more</button></a>
                    </div>
                </div>
                <div class="carousel-item" style="background-image: url(<?php echo base_url(); ?>assets/img/banner/usa/us-banner-03.jpg);">
                    <div class="carousel-caption-left">
                        <h1>Lorem Ipsum is simply dummy text</h1>
                        <a href="#"><button>Know more</button></a>
                    </div>
                </div>
                 <div class="carousel-item" style="background-image: url(<?php echo base_url(); ?>assets/img/banner/usa/us-banner04.jpg);">
                    <div class="carousel-caption-left">
                        <h1>Lorem Ipsum is simply dummy text</h1>
                        <a href="#"><button>Know more</button></a>
                    </div>
                </div>
             
            </div>
            <!--
  <a class="carousel-control-prev" href="#demo" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </a>
  <a class="carousel-control-next" href="#demo" data-slide="next">
    <span class="carousel-control-next-icon"></span>
  </a>
-->
        </div>
    </section>
    <!--================SLIDER END =================-->

    <!--================FEATURED CONTENT =================-->
  <?php include_once('featuredcontent.php')?>


    <!--================FEATURED CONTENT END =================-->

    <!--================HOME ABOUT  =================-->
    <section id="home-about">
        <div class="container-fluid">
            <div class="image-box">
                <div class="image-box__background" style="background-image: url('<?php echo base_url(); ?>assets/img/about/about01.jpg');"></div>
                <div class="image-box__overlay"></div>
                <div class="image-box__content">
                    <div class="container">
                        <span class="category">about us</span>
                        <h1>Explore Water and Shark</h1>
                        <a href="<?php echo base_url(); ?>about"><button>Discover more</button></a>
                    </div>
                </div>
            </div>


        </div>
    </section>
    <!--================HOME ABOUT END =================-->
    <!--================SERVICES CONTENT =================-->
    <section id="services-content">
        <div class="container-fluid">
            <div class="col-md-12">
                <h1><b>Services</b></h1>
            </div>
            <div class="services-container">
                <div class="col-md-12">
                    <div class="row">
                        <div class="services-slide col-lg-3 col-md-6 col-sm-6 col-12">
                            <a href="<?php echo base_url(); ?>services/advisory">
                                <div class="col-md-12 col-sm-12 col-12 image-box"><img src="<?php echo base_url(); ?>assets/img/services-content/Advisory.jpg"></div>
                                <div class="article col-md-12">
                                    <div class="content">
                                        <span class="category">ADVISORY</span>
                                        <span class="title">W&amp;S’s dedicated and highly experienced advisory services teams across the world have the depth of
                                            industry and technical resources to respond rapidly to our clients’ needs.</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="services-slide col-lg-3 col-md-6 col-sm-6 col-12">
                              <a href="<?php echo base_url(); ?>services/audit-assurance">
                            <div class="col-md-12 col-sm-12 col-12 image-box"><img src="<?php echo base_url(); ?>assets/img/services-content/Audit.jpg"></div>
                            <div class="article col-md-12">
                                <div class="content">
                                    <span class="category">AUDIT & ASSURANCE</span>
                                    <span class="title">W&S is committed to consistently delivering quality audits, enabled by the power of technology and the strength of our people.</span>
                                </div>

                            </div>
                            </a>
                        </div>
                        <div class="services-slide col-lg-3 col-md-6 col-sm-6 col-12">
                          <a href="<?php echo base_url(); ?>services/tax">    
                            <div class="col-md-12 col-sm-12 col-12 image-box"><img src="<?php echo base_url(); ?>assets/img/services-content/service01-01.jpg"></div>
                            <div class="article col-md-12">
                                <div class="content">
                                    <span class="category">TAX</span>
                                    <span class="title">Whether you have a single, specific need or require comprehensive service on a worldwide scale, we bring you the knowledge, experience, and resources to help you meet your goals. </span>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="services-slide col-lg-3 col-md-6 col-sm-6 col-12">
                          <a href="<?php echo base_url(); ?>services/legal">    
                            <div class="col-md-12 col-sm-12 col-12 image-box"><img src="<?php echo base_url(); ?>assets/img/services-content/Legal.jpg"></div>
                            <div class="article col-md-12">
                                <div class="content">
                                    <span class="category">LEGAL</span>
                                    <span class="title">Our corporate lawyers can advise and support you with regard to a wide range of areas at both national and international level.</span>
                                </div>
                            </div>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </section>


    <!--================SERVICES CONTENT END =================-->

    <!--================INDUSTRIES CONTENT =================-->
      <section id="industries-content-1">
        <div class="container-fluid">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <h1><b style="color:#0079c1;">Industries We Cater To</b></h1>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="each">
                            <a href="<?php echo base_url(); ?>industries" class="btn"><span>View all industries</span></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="row">
                    <div class="swiped col-lg-3 col-md-6 col-sm-6 col-xs-12">
                      <a href="<?php echo base_url(); ?>industries/consumer-retail" style="text-decoration:none;">    
                        <div class="col-md-12 col-sm-12 col-12 image-box"><img src="<?php echo base_url(); ?>assets/img/industries/retail.jpg"></div>
                        <div class="article col-md-12">
                            <div class="content">
                                <span class="category">Retail</span>
                                <span class="title">We are dedicated to serve companies in the Consumer & Retail Sector through our professionals having access to Global Industry insights, leading practices and the latest innovative solutions.</span>
                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="swiped col-lg-3 col-md-6 col-sm-6 col-xs-12">
                          <a href="<?php echo base_url(); ?>industries/healthcare-lifescience" style="text-decoration:none;">
                        <div class="col-md-12 col-sm-12 col-12 image-box"><img src="<?php echo base_url(); ?>assets/img/industries/healthcare.jpg"></div>
                        <div class="article col-md-12">
                            <div class="content">
                                <span class="category">Healthcare</span>
                                <span class="title">Our team provides proactive insights and pragmatic ideas to increase your bottom line and deliver better outcomes.</span>
                            </div>
                              </div></a>
                    </div>
                    <div class="swiped col-lg-3 col-md-6 col-sm-6 col-xs-12">
                      <a href="<?php echo base_url(); ?>industries/industrial-manufacturing" style="text-decoration:none;">    
                        <div class="col-md-12 col-sm-12 col-12 image-box"><img src="<?php echo base_url(); ?>assets/img/industries/manufacturing.jpg"></div>
                        <div class="article col-md-12">
                            <div class="content">
                                <span class="category">Manufacturing</span>
                                <span class="title">Whether you want to transform your enterprise, grow your business, manage your risks, improve your performance or enhance your customer relationships, W&S can help.</span>
                            </div>
                          </div></a>
                    </div>
                    <div class="swiped col-lg-3 col-md-6 col-sm-6 col-xs-12">
                          <a href="<?php echo base_url(); ?>industries/real-estate.html" style="text-decoration:none;">
                        <div class="col-md-12 col-sm-12 col-12 image-box"><img src="<?php echo base_url(); ?>assets/img/industries/realestate.jpg"></div>

                        <div class="article col-md-12">
                            <div class="content">
                                <span class="category">Real Estate</span>
                                <span class="title">W&S is involved in every stage of the investment property and investment lifecycle, and offers experience in working with all levels of stakeholders throughout the real estate industry.</span>
                            </div>
                              </div></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="industries-content-2" style="background-image: url('<?php echo base_url(); ?>assets/img/industries/Industries01.jpg');">
        <div class="container-fluid">
            <div class="col-md-6 article">
                <div class="overlay">
                    <h2>"An Expert for every Industries"</h2>
                    
                    <a href="<?php echo base_url(); ?>industries"><button class="btn">View more</button></a>
                </div>

            </div>
            <div class="col-md-6">
            </div>
        </div>
    </section>
    <!--================INDUSTRIES CONTENT END =================-->

    <!--================FEATURED CONTENT =================-->
    <section id="featured-content">
        <div class="container-fluid">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <h1><b style="color:#0079c1;">Insights</b></h1>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="each">
                            <a href="<?php echo base_url(); ?>insights" class="btn"><span>View all insights</span></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="swiper-container">
                <div class="swiper-wrapper">
                           
                   <?php           
foreach ($fetchinsighthomepage->result() as $row)  
{                      
?>        <a href="<?php echo base_url() .'insights/'.$row->link; ?>" class="swiper-slide" style="text-decoration:none;">
                        <div class="col-md-12 image-box"><img src="<?php echo base_url() .'assets/img/insights/'.$row->insightid.'/'.$row->thumbimg; ?>"></div>
                        <div class="article">
                            <div class="content">
                                <span class="category">Insight</span>
                                <span class="title titlecut"><?php echo $row->title; ?></span>
                            </div>
                            <div class="content-bottom">
                                <span class="text cut"><?php echo $row->short; ?></span>
                            </div>
                        </div>
                    </a>
               <?php } ?>    
                  

                </div>
                <!-- Add Pagination -->
                <!--    <div class="swiper-pagination"></div>-->
                <!-- Add Arrows -->



            </div>
            <div class="col-md-12 directionnav">
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-4 col-4 "></div>
                    <div class="col-md-2 col-sm-2 col-xs-2 col-2">
                        <div class="swiper-button-prev"><i class='fas fa-long-arrow-alt-left'></i></div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2 col-2">
                        <div class="swiper-button-next"><i class='fas fa-long-arrow-alt-right'></i></div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-4 col-4"></div>
                </div>
            </div>
        </div>

    </section>


    <!--================FEATURED CONTENT END =================-->

    <!--================GLOBAL CONTENT END =================-->
    <section id="global-content" style="display:none;">
        <div class="container-fluid">
            <div class="col-md-12">
                <h1><b style="color:#0079c1;">Global Reach</b></h1>
            </div>
            <div class="col-md-12"><img src="<?php echo base_url(); ?>assets/img/map/W&S-Map01.gif"></div>
        </div>
    </section>
    
    
    <section id="global-content1">
        <div class="container-fluid">
            <div class="col-md-12">
                <h1><b style="color:#0079c1;">Global Reach</b></h1>
            </div>
            <div class="col-md-12 map">
                <img src="<?php echo base_url(); ?>assets/img/map/worldmap.jpg">
                <span class="marker1"></span>
                <a href="<?php echo base_url(); ?>locations"><p class="pmarker1">Canada</p></a>
                <span class="marker2"></span>
                <a href="<?php echo base_url(); ?>locations"><p class="pmarker2">United States<br> of Amercia</p></a>
                <span class="marker3"></span>
                <a href="<?php echo base_url(); ?>locations"><p class="pmarker3">United Kingdom</p></a>
                <span class="marker4"></span>
                <a href="<?php echo base_url(); ?>locations"><p class="pmarker4">Europe</p></a>
                <span class="marker5"></span>
                <a href="<?php echo base_url(); ?>locations"><p class="pmarker5">Africa</p></a>
                <span class="marker6"></span>
                <a href="<?php echo base_url(); ?>locations"><p class="pmarker6">United Arab <br>Emirates</p></a>
                <span class="marker7"></span>
                <a href="<?php echo base_url(); ?>locations"><p class="pmarker7">India</p></a>
                <span class="marker8"></span>
                <a href="<?php echo base_url(); ?>locations"><p class="pmarker8">Singapore</p></a>
                <span class="marker9"></span>
                <a href="<?php echo base_url(); ?>locations"><p class="pmarker9">Hong Kong</p></a>
                <span class="marker10"></span>
                <a href="<?php echo base_url(); ?>locations"><p class="pmarker10">Australia</p></a>
                
                </div>
        </div>
    </section>
    <!--================GLOBAL CONTENT END =================-->



    <!--================BLOG CONTENT END =================-->

    <!--================HOME CAREER  =================-->
    <section id="home-career">
        <div class="container-fluid">
            <div class="image-box">
                <div class="image-box__background" style="background-image: url('<?php echo base_url(); ?>assets/img/careers/careers01.jpg');"></div>
                <div class="image-box__overlay"></div>
                <div class="image-box__content">
                    <div class="container">
                        <span class="category">Careers</span>
                        <h1>We don’t have bosses or managers, we have a culture, an ecosystem!</h1>
                        <!--<p>We don’t have bosses or managers, we have a culture, an ecosystem!</p>-->
                        <a href="<?php echo base_url(); ?>careers"><button>Learn more about us</button></a>
                    </div>
                </div>
            </div>


        </div>
    </section>
    <!--================HOME CAREER END =================-->


    <!--================NEWS-EVENT CONTENT  =================-->
    <!--<section id="news-event-content">-->
    <!--    <div class="container-fluid">-->
    <!--        <div class="col-md-12">-->
    <!--            <h1><b style="color:#0079c1;">As Featured In</b></h1>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--    <div class="container">-->
    <!--        <div class="customer-logos slider">-->
    <!--            <div class="slide"><img src="<?php echo base_url(); ?>assets/img/news-event/insight-seenin.png"></div>-->
    <!--            <div class="slide"><img src="<?php echo base_url(); ?>assets/img/news-event/hindustan-seen.png"></div>-->
    <!--            <div class="slide"><img src="<?php echo base_url(); ?>assets/img/news-event/iifl-seen.png"></div>-->
    <!--            <div class="slide"><img src="<?php echo base_url(); ?>assets/img/news-event/abp-seen.png"></div>-->
    <!--            <div class="slide"><img src="<?php echo base_url(); ?>assets/img/news-event/freepress-unseen.png"></div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <!--================NEWS-EVENT CONTENT END =================-->


    <!--================FEATURED CONTENT =================-->
    <section id="featured-content">
        <div class="container-fluid" style="background-color: #cacaca87;">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <h1><b style="color:#0079c1;">Blogs</b></h1>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="each">
                            <a href="<?php echo base_url(); ?>blog" class="btn"><span>View all blogs</span></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="swiper-container">
                <div class="swiper-wrapper">
                                <?php           
foreach ($fetchbloghomepage->result() as $row)  
{                      
?>        <a href="<?php echo base_url() .'blog/'.$row->link; ?>" class="swiper-slide" style="text-decoration:none;">
                        <div class="col-md-12 image-box"><img src="<?php echo base_url() .'assets/img/blog/'.$row->blogid.'/'.$row->thumbimg; ?>"></div>
                        <div class="article">
                            <div class="content">
                                <span class="category">Blog</span>
                                <span class="title titlecut"><?php echo $row->title; ?></span>
                            </div>
                            <div class="content-bottom">
                                <span class="text cut"><?php echo $row->short; ?></span>
                            </div>
                        </div>
                    </a>
               <?php } ?>    

                </div>
                <!-- Add Pagination -->
                <!--    <div class="swiper-pagination"></div>-->
                <!-- Add Arrows -->



            </div>
            <div class="col-md-12 directionnav">
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-4 col-4 "></div>
                    <div class="col-md-2 col-sm-2 col-xs-2 col-2">
                        <div class="swiper-button-prev"><i class='fas fa-long-arrow-alt-left'></i></div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2 col-2">
                        <div class="swiper-button-next"><i class='fas fa-long-arrow-alt-right'></i></div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-4 col-4"></div>
                </div>
            </div>
        </div>

    </section>


    <!--================FEATURED CONTENT END =================-->


    <!--================HOME CONTACT  =================-->
    <section id="home-contact">
        <div class="container-fluid">
            <div class="image-box">
                <div class="image-box__background" style="background-image: url('<?php echo base_url(); ?>assets/img/contact/contact.jpg');"></div>
                <div class="image-box__overlay"></div>
                <div class="image-box__content">
                    <div class="container">
                        <span class="category">Contact us</span>
                        <h1>For every curious question, there is a well-thought solution, and we have it for you!</h1>
                        <!--<p>For every curious question, there is a well-thought solution, and we have it for you!</p>-->
                        <a href="<?php echo base_url(); ?>contact"><button>Contact now</button></a>
                    </div>
                </div>
            </div>


        </div>
    </section>
    <!--================HOME CONTACT END =================-->


    <!--================FOOTER =================-->

 <?php include_once('footer.php')?>
    <!--================FOOTER END =================-->


 <?php include_once('bottomlink.php')?>
</body>

</html>