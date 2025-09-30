<!DOCTYPE html>
<html lang="en">

<head>
<title>.:Water And Shark:.</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">  
    <meta name="description" content="">
    <meta name="robots" content="" />
    <meta name="keywords" content="" />
  <?php include_once('headlink.php')?>
    <style>
    #slider1 .carousel-item::before{ 
    content: '';
    position: absolute;
    top: 0;
    right: -999em;
    bottom: 0;
    left: -999em;
    background-image: linear-gradient(to bottom, transparent 0%, transparent 20%);
}
    
    </style>
</head>
<?php include_once('tawk.php')?>
<body>
  <?php include_once('header.php')?>

    <!--================NAVBAR LARGE DEVICE =================-->
    <!--================SERVICES_MAIN-SEC-1 =================-->
    <section id="services-main-sec-1">
        <div class="container-fluid">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item"><a class="active" style="color:black">Blojjjjg</a></li>
                </ol>
            </nav>
        </div>
    </section>
 
   <section id="slider1">
        <div id="demo" class="carousel slide" data-ride="carousel" data-interval="3000">
            <ul class="carousel-indicators">
                <li data-target="#demo" data-slide-to="0" class="active"></li>
            </ul>
            <div class="carousel-inner">
              
                <div class="carousel-item active" style="background-image: url(<?php echo base_url(); ?>assets/img/blog/blogs-02.jpg);">
                   
                </div>
               
            </div>
        </div>
    </section>
    <!--================SLIDER END =================-->


   

    <!--================BLOGHOME SEC-3=================-->
    <section id="bloghome-sec-3">
        <div class="container-fluid">
            <div class="col-md-12">
                <div class="row" id="maininsight">
                    <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12 insightdiv1">
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mainblogdiv">
                                <div class="col-md-12 blogdiv">
                                    <a href="">
                                        <div class="imgdiv">
                                            <img src="assets/img/blog/blog1/listofdocs_usa-800x445.jpeg">
                                            <div class="overlay"></div>
                                            
                                        </div>
                                    </a>

                                    <div class="content">
                                        <span class="category">USA </span>
                                        <a href=" "><span class="title"> List of All Documents Required to Start a Company in USA</span></a>
                                        <span class="date">03/10/2019 </span>
                                        <p class="cut">Are you planning to incorporate your business in the USA? But to do so there are certain documents required to start a company in the USA. </p>
                                        <a href=""><span class="readmore">read more ></span></a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mainblogdiv">
                                <div class="col-md-12 blogdiv">
                                    <a href="">
                                        <div class="imgdiv">
                                            <img src="assets/img/blog/blog18/general_costs_for_company_formation_in_usa-800x445.jpg">
                                            <div class="overlay"></div>
                                            
                                        </div>
                                    </a>

                                    <div class="content">
                                        <span class="category">USA </span>
                                        <a href=" "><span class="title"> What are the General costs for company formation in USA?</span></a>
                                        <span class="date">23/09/2019 </span>
                                        <p class="cut">Incorporating your company in the United States of America 
                                        is a golden opportunity for your business to flourish in the country and subsequently, 
                                        the world. With that comes the costs </p>
                                        <a href=""><span class="readmore">read more ></span></a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mainblogdiv">
                                <div class="col-md-12 blogdiv">
                                    <a href="">
                                        <div class="imgdiv">
                                            <img src="assets/img/blog/blog20/divisive-merger-provisions-for-limited-partnerships-delaware-law.jpg">
                                            <div class="overlay"></div>
                                            
                                        </div>
                                    </a>

                                    <div class="content">
                                        <span class="category">USA </span>
                                        <a href=" "><span class="title"> Divisive Merger Provisions for Limited Partnerships by Delaware Law</span></a>
                                        <span class="date">27/08/2019 </span>
                                        <p class="cut">Running a business is not always smooth sailing. Business partnerships can become nasty,
                                        which can lead to the termination of the business as a whole. In order to protect two or more </p>
                                        <a href=""><span class="readmore">read more ></span></a>
                                    </div>
                                </div>
                            </div>
       
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 insightdiv2">
                    <div class="greydiv col-md-12">
                    <h3>Filter your blogs</h3> 
                    <form method="post">
                     <div class="form-group">
    <div class="selectWrapper">
    <select class="filterblog"  id="geography" name="geography">
      <option value="" selected>Select country</option>
      <option value="Global">Global</option>
      <option value="India">India</option>
      <option value="USA">USA</option>
      <option value="UAE">UAE</option>
      <option value="UK">UK</option>
      <option value="Singapore">Singapore</option>
     <option value="Australia">Australia</option>    
      <option value="Canada">Canada</option>
    <option value="Africa">Africa</option>    
    </select>
                    </div></div> 
                    <div class="form-group">
    <div class="selectWrapper">
    <select class="filterblog"  id="month" name="month">
      <option value="" selected>Select month</option>
      <option value="01">Jan</option>
      <option value="02">Feb</option>
      <option value="03">Mar</option>
      <option value="04">Apr</option>
       <option value="05">May</option>
        <option value="06">Jun</option>
         <option value="07">July</option>
          <option value="08">Aug</option>
           <option value="09">Sept</option>
            <option value="10">Oct</option>
             <option value="11">Nov</option>
              <option value="12">Dec</option>
    </select>
                    </div></div> 
                  <div class="form-group">
    <div class="selectWrapper">
    <select class="filterblog"  id="year" name="year">
      <option value="" selected>Select year</option>
      <option value="2020">2020</option>
      <option value="2019">2019</option>
      <option value="2018">2018</option>
      <option value="2017">2017</option>
    </select>
                    </div></div> 
                    
                    </form>    
                        
                        </div>
 
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--================BLOGHOME SEC-3 END=================-->

    <!--================FOOTER =================-->
  <?php include_once('footer.php')?>

    <!--================FOOTER END =================-->

<script type='text/javascript' language='javascript'>
    $(document).ready(function(){
        
  var country = $('#geography').val();
  var month = $('#month').val();
  var year = $('#year').val();
    $.ajax({
            url:"<?php echo base_url();?>admin/filterblog",
            type: 'POST',
            data: {
                    'geography': country,
                    'month': month,
                    'year': year,
                },
            dataType: 'JSON',

            success:function (data) {
           
                $('#getblog').html(data);
                $("#bloghome-sec-3 .cut").each(function(i){
    len=$(this).text().length;
    if(len>108)
    {
      $(this).text($(this).text().substr(0,108)+'…');
    }
  });
            }
        });
        

        event.preventDefault();
    });
</script>

<script>
$('.filterblog').on('change', function() {
  var country = $('#geography').val();
  var month = $('#month').val();
  var year = $('#year').val();
    $.ajax({
            url:"<?php echo base_url();?>admin/filterblog",
            type: 'POST',
            data: {
                    'geography': country,
                    'month': month,
                    'year': year,
                },
            dataType: 'JSON',

            success:function (data) {
                if(data!=''){
                $('#getblog').html('');
                $('#getblog').html(data);
                $("#bloghome-sec-3 .cut").each(function(i){
    len=$(this).text().length;
    if(len>108)
    {
      $(this).text($(this).text().substr(0,108)+'…');
    }
  });}
  
  else{
     $('#getblog').html('<div class="col-md-12"><img src="<?php echo base_url();?>assets/img/icons/noresult.gif" style="width:60%;margin:0px auto;display:block;"></div>'); 
  }
            }
        });
  
});
   
</script>
    <!-- Swiper JS -->
  <?php include_once('bottomlink.php')?>
</body>

</html>