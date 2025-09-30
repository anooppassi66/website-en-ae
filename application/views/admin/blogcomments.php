<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin-Dashboard</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.css">
    <script src='https://kit.fontawesome.com/a076d05399.js'></script>
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
         <!-- Select2 -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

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
                            <h1 class="m-0 text-dark">Blog comments</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/index">Home</a></li>
                                <li class="breadcrumb-item active">Blogs</li>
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
                                    <div class="col-md-8">
                                        <h3 class="card-title">
                                              <?php
              
foreach ($blogname->result() as $row)  
{
         
?> <?php echo $row->title; ?><?php } ?>
                                        </h3>
                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-2"></div>

                                </div>
                                <div class="row" style="margin:20px 0px;">

                                    <div class="col-md-12">
                                        <div id="msgs"></div>
                                    </div>
                                </div>

                            </div>
                            <div class="card card-body" id="matter">
                                     <input type="text" value="<?php echo $blogid ?>" id="blogid" hidden>
                               <table id="example1" class="table table-bordered table-striped" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Comment</th>
                                            <th>Action</th>
                                            <th>Remove</th>
                                        </tr>
                                    </thead>
                                   <tbody></tbody>
                                 

                                  

                                </table>

                            </div>
                            <!-- /.card-header -->
                        </div>
                    </div>
                    <!-- /.col-->
                </div>
                <!-- ./row -->
            </section>
     
            
    </div>      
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
   $("input[type='image']").click(function() {
    $("input[id='files']").click();
}); 
    </script>

    
  
<script type="text/javascript">

var save_method; //for save method string
var table;
var base_url = '<?php echo base_url();?>';

$(document).ready(function() {
     var blogid = $('#blogid').val();
window.history.replaceState('','',window.location.href)
    //datatables
    table = $('#example1').DataTable({ 
       
        
        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.

        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": "<?php echo base_url(); ?>admin/fetchallcomment/"+blogid,
            "type": "POST"
        },

        //Set column definition initialisation properties.
        "columnDefs": [
            { 
                "targets": [ -1 ], //last column
                "orderable": false, //set not orderable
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




function edit_blog(id)
{
    $('#upload_form1')[0].reset(); // reset form on modals

    //Ajax Load data from ajax
    $.ajax({
        url: "<?php echo site_url('admin/fetchblogdata')?>/" + id,
        type: "GET",
        dataType: "JSON",
        success: function(data)
        { 
     
            var str = data.uploaded;
            var date = (str.split(' ').join('T')); 
            var str1 = data.created;
            var date1 = (str1.split(' ').join('T'));
            $('.textarea1').summernote('code', ''+data.content+'');
            var valoresArea=data.geography;
            var selectedItems =[];
// it has the multiple values to set separated by comma
var arrayArea = valoresArea.split(',');
selectedItems.push(arrayArea);
$('#geography1').select2('val',selectedItems); 
            $('[name="blogid"]').val(data.blogid);
            $('[name="title1"]').val(data.title);
            $('[name="datetoday1"]').val(date);
            $('[name="updateddate"]').val(date1);
            $('[name="link1"]').val(data.link);
            $('[name="short1"]').val(data.short);
            $('[name="img1"]').val(data.thumbimg);
            $('[name="img11"]').val(data.coverimg);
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
                $('#thumbimg div').html('<img src="'+base_url+'assets/img/blog/'+data.blogid+'/'+data.thumbimg+'" style="width:50%;margin:20px auto;" id="image1">'); // show photo photo

            }
            else
            {
                $('#thumbimg div').text('(No photo)');
            }
            
            
              
             if(data.coverimg)
            {
                $('#coverimg div').html('<img src="'+base_url+'assets/img/blog/'+data.blogid+'/'+data.coverimg+'" style="width:50%;margin:20px auto;" id="imaget1">'); // show photo photo

            }
            else
            {
                $('#coverimg div').text('(No photo)');
            }
            


        },
    });
}

function reload_table()
{
    table.ajax.reload(null,false); //reload datatable ajax 
}


</script>

  
    <script>
        $(function() {
      
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });
    </script>
    <script>
    function deletecomment(blogid,id) {
          if(confirm('Are you sure delete this blog?'))
    {
         $.ajax({
                url: "<?php echo base_url(); ?>admin/deletecommentblog",
                type: "POST",
                data: {
                    'blogid': blogid,
                    'id': id
                },
                success: function(data) {
                    if (data == 'yes') {
                      reload_table();
                         
                    } else {
                    alert('Something went wrong');
                    }
                }
            });
    }
        
    } 
    
    </script>
 <script type="text/javascript">
        function enable(enable,blogid,id) {
            
            $.ajax({
                url: "<?php echo base_url(); ?>admin/blogcommentstatus",
                type: "POST",
                data: {
                    'status': enable,
                    'blogid': blogid,
                    'id': id
                },
                success: function(data) {
                    if (data == 'yes') {
                      reload_table();
                         
                    } else {
                      $("#msgs").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Something went wrong!</strong></div>');
                                setTimeout(function() {
                                    $(".alert").fadeTo(100, 0).slideUp(100, function() {
                                        $(this).remove();
                                    });
                                }, 2000);
                    }
                }
            });

        }
    </script>

          <script type="text/javascript">
        document.getElementById("filespdf").onchange = function() {
            var reader = new FileReader();

            reader.onload = function(e) {
                // get loaded data and render thumbnail.
                document.getElementById("pdft").src = e.target.result;
            };
         
            // read the image file as a data URL.
            reader.readAsDataURL(this.files[0]);
        };
    </script>
          <script type="text/javascript">
        document.getElementById("filespdf1").onchange = function() {
            var reader = new FileReader();

            reader.onload = function(e) {
                // get loaded data and render thumbnail.
                document.getElementById("pdft1").src = e.target.result;
            };
         
            // read the image file as a data URL.
            reader.readAsDataURL(this.files[0]);
        };
    </script>  
        <script type="text/javascript">
        document.getElementById("files").onchange = function() {
            var reader = new FileReader();

            reader.onload = function(e) {
                // get loaded data and render thumbnail.
                document.getElementById("image").src = e.target.result;
            };

            // read the image file as a data URL.
            reader.readAsDataURL(this.files[0]);
        };
    </script>
        <script type="text/javascript">
        document.getElementById("filest").onchange = function() {
            var reader = new FileReader();

            reader.onload = function(e) {
                // get loaded data and render thumbnail.
                document.getElementById("imaget").src = e.target.result;
            };

            // read the image file as a data URL.
            reader.readAsDataURL(this.files[0]);
        };
    </script>
            <script type="text/javascript">
        document.getElementById("filest1").onchange = function() {
            var reader = new FileReader();

            reader.onload = function(e) {
                // get loaded data and render thumbnail.
                document.getElementById("imaget1").src = e.target.result;
            };

            // read the image file as a data URL.
            reader.readAsDataURL(this.files[0]);
        };
    </script>
    <script type="text/javascript">
        document.getElementById("files1").onchange = function() {
            var reader = new FileReader();

            reader.onload = function(e) {
                // get loaded data and render thumbnail.
                document.getElementById("image1").src = e.target.result;
            };

            // read the image file as a data URL.
            reader.readAsDataURL(this.files[0]);
        };
    </script>
  
    <script type="text/javascript">
        $(document).ready(function() {
            bsCustomFileInput.init();
        });
    </script>


<script>
  $(function () {
    // Summernote
      $('.textarea').summernote({         
  fontNames: ['GT-Walsheim-Pro-Medium'],
  fontNamesIgnoreCheck: ['GT-Walsheim-Pro-Medium'],  
  fontSizes: ['10', '11', '12', '14', '16', '18', '24', '36', '48'],
  styleTags: [
    'p',
        { title: 'Blockquote', tag: 'blockquote', className: 'blockquote', value: 'blockquote' },
        'pre', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'
	],          
toolbar: [
['fontname', ['fontname']],
['style', ['style']],
['fontsize', ['fontsize']],
['color', ['color']],
['para', ['ul', 'ol', 'paragraph']],
['height', ['height']],
['insert', ['link', 'table', 'hr']],
['view', ['fullscreen', 'codeview', 'help']],    
['misc', ['fullscreen', 'undo', 'redo']]
],          
          
});
  })
</script>   
<script>
  $(function () {
    // Summernote
         $('.textarea1').summernote({
   fontNames: ['GT-Walsheim-Pro-Medium'],
  fontNamesIgnoreCheck: ['GT-Walsheim-Pro-Medium'],  
  fontSizes: ['10', '11', '12', '14', '16', '18', '24', '36', '48'],
  styleTags: [
    'p',
        { title: 'Blockquote', tag: 'blockquote', className: 'blockquote', value: 'blockquote' },
        'pre', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'
	],          
toolbar: [
['fontname', ['fontname']],
['style', ['style']],
['fontsize', ['fontsize']],
['color', ['color']],
['para', ['ul', 'ol', 'paragraph']],
['height', ['height']],
['insert', ['link', 'table', 'hr']],
['view', ['fullscreen', 'codeview', 'help']],    
['misc', ['fullscreen', 'undo', 'redo']]
],          
          
});
  })
</script>       
 
    <!-- jQuery -->
    <script src="<?php echo base_url(); ?>plugins/jquery/jquery.min.js"></script>
    <!-- jQuery UI 1.11.4 -->
    <!--<script src="<?php echo base_url(); ?>plugins/jquery-ui/jquery-ui.min.js"></script>-->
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
      <!-- Select2 -->
<script src="<?php echo base_url(); ?>plugins/select2/js/select2.full.min.js"></script>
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
        <script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date range picker
    $('#reservationdate').datetimepicker({
        format: 'L'
    });
    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'MM/DD/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })
    
    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
      $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    });

    $("input[data-bootstrap-switch]").each(function(){
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    });

  })
</script>
</body>

</html>