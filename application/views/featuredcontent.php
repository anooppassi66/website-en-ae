    <section id="featured-content">
        <div class="container-fluid">
            <div class="col-md-12">
                <h2><b>Featured Content</b></h2>
            </div>

            <div class="swiper-container">
                <div class="swiper-wrapper">
                 <?php           
foreach ($fetchoneinsight->result() as $row)  
{                      
?>  
                    <a href="<?php echo base_url() .'insights/'.$row->link; ?>" class="swiper-slide" style="text-decoration:none;">
                        <div class="col-md-12 image-box"><img src="<?php echo base_url() .'assets/img/insights/'.$row->insightid.'/'.$row->thumbimg; ?>"></div>
                        <div class="article">
                            <div class="content">
                                <span class="category">Insight</span>
                                <span class="title titlecut"><?php echo $row->title;?></span>
                            </div>
                            <div class="content-bottom">
                                <span class="text cut"><?php echo $row->short;?></span>
                            </div>
                        </div>
                    </a>
        <?php } ?>            
          
                   <?php           
foreach ($fetchoneblog->result() as $row)  
{                      
?>                   <a href="<?php echo base_url() .'blog/'.$row->link; ?>" class="swiper-slide" style="text-decoration:none;">
                        <div class="col-md-12 image-box"><img src="<?php echo base_url() .'assets/img/blog/'.$row->blogid.'/'.$row->thumbimg; ?>"></div>
                        <div class="article">
                            <div class="content">
                                <span class="category">Blog</span>
                                <span class="title titlecut"><?php echo $row->title;?></span>
                            </div>
                            <div class="content-bottom">
                                <span class="text cut"><?php echo $row->short;?></span>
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