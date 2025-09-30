<!DOCTYPE html>
<html lang="en">
      <?php          
foreach ($blogview->result() as $row)  
{   
$topic= $row->title;
$meta_title= isset($row->meta_title)?$row->meta_title:$row->title;
$meta_description= isset($row->meta_description)?$row->meta_description:$row->short;
$link=$row->link;
$blogid= $row->blogid;     
$content= $row->content; 
$short= $row->short; 
$coverimg=$row->coverimg;
$thumbimg=$row->thumbimg;
$geography=$row->geography;    
$day = date("d", strtotime($row->created));     
$month = date("F", strtotime($row->created));  
$year = date("Y", strtotime($row->created));     
    
?>                    
  
<?php } ?>
<head>
<title><?php if($meta_title!=''){echo $meta_title;} else{
    echo '.:Water And Shark:.';}?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">  
    <meta name="description" content="<?php echo $meta_description; ?>">
    <meta name="robots" content="" />
    <meta name="keywords" content="" />
    <meta property="og:title" content="<?php echo $topic;?>">
    <meta property="og:description" content="<?php echo $short;?>">
    <meta property="og:type" content="article" />
<meta property="og:url" content="<?php echo base_url() .'blog/'.$link; ?>">
<link rel="canonical" href="<?php echo base_url() .'blog/'.$link; ?>" />
<meta property="og:image" content="<?php echo base_url() .'assets/img/blog/'.$blogid.'/'.$thumbimg; ?>">
<meta property="twitter:title" content="<?php echo $topic;?>">
    <meta property="twitter:description" content="<?php echo $short;?>">
    <meta property="twitter:type" content="article" />
    <meta property="twitter:url" content="<?php echo base_url() .'blog/'.$link; ?>">
<meta property="twitter:image" content="<?php echo base_url() .'assets/img/blog/'.$blogid.'/'.$thumbimg; ?>">
<meta name="twitter:card" content="summary_large_image">
<?php include_once('headlink.php')?>
<style>
    h3{
        color:black;
    }
</style>
</head>
<?php include_once('tawk.php')?>
<body>
<?php include_once('header.php')?>

    <!--================NAVBAR LARGE DEVICE =================-->

    <!--================BLOGPOST1 LARGE DEVICE =================-->
    <section id="blogpost1">
        <div class="container-fluid">
            <div class="col-md-12">
                <div class="row">
                    
                    <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-md-12 paddingblog">
                                <span class="tag"><i class='fas fa-tag'></i> <?php echo $geography; ?></span>
                                <h1><?php echo $topic; ?></h1>
                                <span class="date"><i class='fas fa-clock'></i><?php echo $month;?> <?php echo $day;?>, <?php echo $year;?></span>
                                <span class="date"><i class='fas fa-user-circle'></i> waterandshark</span>
                                <span class="date" id="date"></span>
                                <img src="<?php echo base_url() .'assets/img/blog/'.$blogid.'/'.$coverimg; ?>" alt="<?php echo $coverimg ?>" class="blogimg">
                                <div>
                                <?php echo $content; ?>
                                
                                </div>
                                
                                <div class="socialicon">
                                 <h2>Share blog on</h2>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo base_url() .'blog/'.$link; ?>"><i class='fab fa-facebook'></i></a>
                                    <a href="https://twitter.com/intent/tweet?url=<?php echo base_url() .'blog/'.$link; ?>"><i class='fab fa-twitter'></i></a>
                                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo base_url() .'blog/'.$link; ?>"><i class='fab fa-linkedin-in'></i></a>

                                </div>
                                <div class="comment">
                                    <h2>Comment</h2>
                                    <input type="text" id="no" value="2" hidden>
                                    <div id="getblog"></div>
                                    <button id="loadmore"><span>Load more</span></button>
                                </div>
                                <div class="reply">
                                    <h2>Leave a Reply</h2>
                                  <form method="post" id="comment_form" enctype="multipart/form-data">
                                        <p>Comment</p>
                                        <textarea name="comment" id="comment" required></textarea>
                                        <p>Name</p>
                                        <input type="text" name="fname" id="fname" required>
                                        <p>Email</p>
                                        <input type="email" name="email" id="email" required>
                                        <input type="text" name="blogid" value="<?php echo $blogid;?>" id="blogid" readonly hidden>
                                        <div id="msg"></div>
                                        <button type="submit"><span>Post comment<i class='fab fa-telegram-plane'></i></span></button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                    
                        <div class="col-md-12" style="padding: 0px;">
                            <h5>Recent Posts</h5>
                            <div class="recent">
                                  <?php          
foreach ($blogrecent->result() as $row)  
{  ?>
                                <div class="col-md-12 article">
                                    <a href="<?php echo base_url(); ?>blog/<?php echo $row->link; ?>">
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4" style="padding-right: 0px;"><img class="recentimg" src="<?php echo base_url() .'assets/img/blog/'.$row->blogid.'/'.$row->thumbimg; ?> " alt="<?php $row->thumbimg ?>"></div>
                                            <div class="col-md-8 col-sm-8" style="padding-right: 0px;"><span class="recentdate"><?php echo date("F", strtotime($row->created)); ?> <?php echo date("d", strtotime($row->created)); ?>, <?php echo date("Y", strtotime($row->created)); ?></span><span class="recenttitle titlecut1"><?php echo $row->title; ?></span></div>
                                        </div>
                                    </a>
                                </div>
                        <?php } ?>        
                                
                             

                            </div>


                        </div>
<!--
                        <div class="col-md-12" style="padding: 0px;">
                            <h5>Archive</h5>
                            <div class="archive">
                                <div class="col-md-12 article1">
                                    <div class="row">
                                        <div class="col-md-10 col-sm-10 col-10">
                                            <p class="para">April 2020</p>
                                        </div>
                                        <div class="col-md-2 col-sm-2 col-2">
                                            <p class="para1">(1)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="archive">
                                <div class="col-md-12 article1">
                                    <div class="row">
                                        <div class="col-md-10 col-sm-10 col-10">
                                            <p class="para">April 2020</p>
                                        </div>
                                        <div class="col-md-2 col-sm-2 col-2">
                                            <p class="para1">(1)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="archive">
                                <div class="col-md-12 article1">
                                    <div class="row">
                                        <div class="col-md-10 col-sm-10 col-10">
                                            <p class="para">April 2020</p>
                                        </div>
                                        <div class="col-md-2 col-sm-2 col-2">
                                            <p class="para1">(1)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
-->
                    </div>
                </div>
            </div>

        </div>

    </section>



    <!--================BLOGPOST1 LARGE DEVICE =================-->


    <!--================FOOTER =================-->
<?php include_once('footer.php')?>

    <!--================FOOTER END =================-->
<script>
$(document).ready(function() {
window.history.replaceState('','',window.location.href)
var blogid= $('#blogid').val();
  $.ajax({
            url:"<?php echo base_url();?>admin/showcomment",
            type: 'POST',
            data: {
                    'blogid': blogid
                },
            dataType: 'JSON',

            success:function (data) {
                if(data!=''){
                $('#getblog').html('');
                $('#getblog').html(data);
               }
  
  else{
     $('#getblog').html('<div class="col-md-12"><h1>No comments</h1></div>'); 
  }
            }
        });
        
      $.ajax({
            url:"<?php echo base_url();?>admin/showcommentcount",
            type: 'POST',
            data: {
                    'blogid': blogid
                },
            dataType: 'JSON',

            success:function (data) {
                if(data!=''){
                $('#date').html(data);
               }
  
  else{
     $('#date').html('<div class="col-md-12"><h1>No comments</h1></div>'); 
  }
            }
        });    
    
    $("#loadmore").on('click', function(){
       var blogid= $('#blogid').val();
       var no= $('#no').val();
        $.ajax({
            url:"<?php echo base_url();?>admin/showcomment1",
            type: 'POST',
            data: {
                    'blogid': blogid,
                    'no':no
                },
            dataType: 'JSON',

            success:function (data) {
                if(data!=''){
                $('#getblog').html(data);
                var n = parseInt(no)+parseInt(2);
                $('#no').val(n);
               }
  
  else{
     $('#getblog').html('<div class="col-md-12"><h1>No comments</h1></div>'); 
  }
            }
        });
        });    
        
        $('#comment_form').on('submit', function(e) {
                    e.preventDefault();
                       const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000
    });
                    $.ajax({
                        url: "<?php echo base_url(); ?>admin/addcomment",
                        method:"POST",  
                        data: new FormData(this),   
                        contentType: false,  
                        cache: false,  
                        processData:false, 
                        success: function(data) {
                     if(data=="yes") {
                     $('#comment_form')[0].reset();     
                      toastr.success('Successfully added your comment')
                          
                                
                            } else {
                            toastr.error('Something went wrong!')
                            }
                        }
                    });
                
                }
             ); 
            
            });
    
</script>    

<?php include_once('bottomlink.php')?>
</body>

</html>