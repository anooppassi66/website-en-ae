<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin - Insight Downloaders</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.css">
    <script src='https://kit.fontawesome.com/a076d05399.js'></script>
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
		<script src="<?php echo base_url(); ?>dist/js/jquery.table2excel.js"></script>
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>dist/css/adminlte.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/summernote/summernote-bs4.css">
    
 
    <!-- Google Font: Source Sans Pro -->



    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <style>
    @font-face {
  font-family: GT-Walsheim-Pro-Medium;
  src: url(<?php echo base_url(); ?>assets/fonts/Californian-FB.ttf);
  font-weight: bold;
}
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed" style="font-family: GT-Walsheim-Pro-Regular; ">
    <div class="wrapper">
        <?php include_once('header.php')?>
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0 text-dark">Userdata</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/index">Home</a></li>
                                <li class="breadcrumb-item active">Userdata</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->
            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline card-info">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table2excel table2excel_with_colors" data-tableName="Test Table 3" border="1">
			
                                            <tr>
                                                <th style="background-color: #CBAED6;" class="text-center">Sr. No</th>   
                                                <th style="background-color: #CBAED6;" class="text-center">Dowloaded on</th>
                                                <th style="background-color: #CBAED6;" class="text-center">Email</th>
                                                <th style="background-color: #CBAED6;" class="text-center">Contact</th>
                                                <th style="background-color: #CBAED6;" class="text-center">Insight Link</th>
                                            </tr>
                                            <?php
                                        
                                                $i=0;
                                                foreach ($allinsightdata->result() as $row)  
                                                {
                                                    $dateFormat = date('d M, Y',strtotime($row->submitted_on));
                                                    $i++
                                            ?>
                                            <tr>
                                                <td class="text-center"><?php echo $i; ?></td>
                                                <td class="text-center"><?php echo $dateFormat; ?></td>
                                                <td class="text-center"><?php echo $row->email; ?></td>
                                                <td class="text-center"><?php echo $row->contact; ?></td>
                                                <td class="text-center"><?php echo $row->link; ?></td>
                                            </tr>
                                            <?php } ?>
                                        </table>
	                                    <!-- <button class="exportToExcel btn btn-primary" style="float:right;">Export to excel</button>    -->
                                        
                                    </div>
                                  

                                </div>
                                <div class="row" style="margin:20px 0px;">

                                    <div class="col-md-12">
                                        <div id="msgs"></div>
                                    </div>
                                </div>

                            </div>
                            <div class="card card-body" id="matter" style="display:none;">
                                	
                                <table id="example1" class="table table-bordered table-striped" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Email</th>
                                            <th>Subscribe date</th>
                                        </tr>
                                    </thead>
                                   <tbody>

                                   </tbody>
                                 

                                  

                                </table>


                            </div>
                            <!-- /.card-header -->
                        </div>
                    </div>
                    <!-- /.col-->
                </div>
                <!-- ./row -->
            </section>
        
            
       
            <!-- /.modal -->
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <?php include_once('footer.php')?>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
<script>
			$(function() {
				$(".exportToExcel").click(function(e){
					var table = $(this).prev('.table2excel');
					if(table && table.length){
						var preserveColors = (table.hasClass('table2excel_with_colors') ? true : false);
						$(table).table2excel({
							exclude: ".noExl",
							name: "Excel Document Name",
							filename: "Newsletter.xls",
							fileext: ".xls",
							exclude_img: true,
							exclude_links: true,
							exclude_inputs: true,
							preserveColors: preserveColors
						});
					}
				});
				
			});
		</script>
 <script>
   $("input[type='image']").click(function() {
    $("input[id='files']").click();
}); 
    </script>

    
  
<script type="text/javascript">

var save_method; //for save method string
var table;
var base_url = '<?php echo base_url();?>';

$(document).ready(function() {
    window.history.replaceState('','',window.location.href)
    //datatables
    table = $('#example1').DataTable({ 

        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.

        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": "<?php echo site_url('admin/newsletterfetch')?>",
            "type": "POST"
        },

        //Set column definition initialisation properties.
        "columnDefs": [
            { 
                "targets": [ -1 ], //last column
                "orderable": true, //set not orderable
            },
            { 
                "targets": [ -2 ], //2 last column (photo)
                "orderable": true, //set not orderable
            },
        ],

    });

    //datepicker
    $('.datepicker').datepicker({
        autoclose: true,
        format: "yyyy-mm-dd",
        todayHighlight: true,
        orientation: "top auto",
        todayBtn: true,
        todayHighlight: true,  
    });

    //set input/textarea/select event when change value, remove class error and remove text help block 
    $("input").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
    });
    $("textarea").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
    });
    $("select").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
    });

});




function edit_news(id)
{
    $('#upload_form1')[0].reset(); // reset form on modals

    //Ajax Load data from ajax
    $.ajax({
        url: "<?php echo site_url('admin/fetchnewsdata')?>/" + id,
        type: "GET",
        dataType: "JSON",
        success: function(data)
        { 
     
             var str = data.uploaded;
            var date = (str.split(' ').join('T')); 
            var str1 = data.created;
            var date1 = (str1.split(' ').join('T'));
            $('[name="newsid"]').val(data.newsid);
            $('[name="content1"]').val(data.content);
            $('[name="title1"]').val(data.title);
            $('[name="datetoday1"]').val(date);
            $('[name="updateddate"]').val(date1);
            $('[name="link1"]').val(data.link);
            $('[name="img1"]').val(data.thumbimg);
            $('#update').modal('show'); // show bootstrap modal when complete loaded
            $('.modal-title').text('Edit Blog'); // Set title to Bootstrap modal title
            
            
             if(data.featuredcontent=='1'){
            $('[name="featuredcontent1"]').prop('checked', true);    
            }
            else{
            $('[name="featuredcontent1"]').prop('checked', false);
            }
          
            
            if(data.thumbimg)
            {
                $('#thumbimg div').html('<img src="'+base_url+'assets/img/news/'+data.newsid+'/'+data.thumbimg+'" style="width:50%;margin:20px auto;" id="image1">'); // show photo photo

            }
            else
            {
                $('#thumbimg div').text('(No photo)');
            }
            
            
              
          

        },
    });
}

function reload_table()
{
    table.ajax.reload(null,false); //reload datatable ajax 
}


</script>
   

  
  
     
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- DataTables -->
    <script src="<?php echo base_url(); ?>plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url(); ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url(); ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo base_url(); ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?php echo base_url(); ?>plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <script src="<?php echo base_url(); ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- ChartJS -->
    <script src="<?php echo base_url(); ?>plugins/chart.js/Chart.min.js"></script>
    <!-- Sparkline -->
    <script src="<?php echo base_url(); ?>plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="<?php echo base_url(); ?>plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="<?php echo base_url(); ?>plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="<?php echo base_url(); ?>plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- daterangepicker -->
    <script src="<?php echo base_url(); ?>plugins/moment/moment.min.js"></script>
    <script src="<?php echo base_url(); ?>plugins/daterangepicker/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="<?php echo base_url(); ?>plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <!-- Summernote -->
    <script src="<?php echo base_url(); ?>plugins/summernote/summernote-bs4.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="<?php echo base_url(); ?>plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?php echo base_url(); ?>dist/js/adminlte.js"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="<?php echo base_url(); ?>dist/js/pages/dashboard.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="<?php echo base_url(); ?>dist/js/demo.js"></script>
</body>

</html>