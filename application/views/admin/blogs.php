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
        <?php include_once('header.php') ?>
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0 text-dark">Blogs</h1>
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
                                            ADD NEW BLOGS
                                        </h3>
                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-2"><button type="button" class="btn btn-block btn-primary" data-toggle="modal" data-target="#addnew">Add new</button></div>

                                </div>
                                <div class="row" style="margin:20px 0px;">

                                    <div class="col-md-12">
                                        <div id="msgs"></div>
                                    </div>
                                </div>

                            </div>
                            <div class="card card-body" id="matter">
                                <table id="example1" class="table table-bordered table-striped" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th style="width:30%;">Title</th>
                                            <th>Thumbnail</th>
                                            <th>Status</th>
                                            <th>Comments</th>
                                            <th>Action</th>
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
            <div class="modal" id="addnew">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Add new Blog</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="post" id="upload_form" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="title">Title</label>
                                                <input type="text" class="form-control" name="title" id="title" placeholder="Enter title">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Geography</label>
                                                <select class="select2bs4" multiple="multiple" name="geography[]" data-placeholder="Select country" style="width: 100%;">
                                                    <option value="Global" selected>Global</option>
                                                    <option value="India">India</option>
                                                    <option value="USA">USA</option>
                                                    <option value="UK">UK</option>
                                                    <option value="Singapore">Singapore</option>
                                                    <option value="UAE">UAE</option>
                                                    <option value="Canada">Canada</option>
                                                    <option value="Australia">Australia</option>
                                                    <option value="Hongkong">Hongkong</option>
                                                    <option value="Africa">Africa</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="title">Blog link you want</label>
                                                <input type="text" class="form-control" name="link" id="link" placeholder="Enter link">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Services</label>
                                                <select class="select2bs4" multiple="multiple" name="services[]" data-placeholder="Select services" style="width: 100%;">
                                                    
                                                <?php foreach ($fetchnavmainservices as $mainservice => $subservice) { ?>
                                                    <option value="<?php echo $mainservice; ?>"><?php  echo $subservice[0]->service_display_name; ?></option>
                                                <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">

                                        <input type="checkbox" name="featuredcontent" value="1" id="featuredcontent">
                                        Show on homepage
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="add_meta_title">Meta Title</label>
                                                <input type="text" class="form-control" name="meta_title" id="add_meta_title">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="add_meta_description">Meta Description</label>
                                                <input type="text" class="form-control" name="meta_description" id="add_meta_description">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="add_meta_keywords">Meta Keywords</label>
                                                <input type="text" class="form-control" name="meta_keywords" id="add_meta_keywords">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="add_related_blogs">Related Blogs</label>
                                        <input type="text" class="form-control" name="related_blogs" id="add_related_blogs">
                                    </div>
                                    <div class="form-group">
                                        <label for="datetoday">Select upload date</label>
                                        <input type="datetime-local" class="form-control" name="datetoday" id="datetoday">
                                    </div>
                                    <div class="form-group">
                                        <label for="short">Short description</label>
                                        <textarea type="text" class="form-control" name="short" maxlength="183" id="short" placeholder="Enter short description" style="width: 100%; height: 100px;"></textarea>
                                    </div>


                                    <div class="form-group">
                                        <label for="content">Content</label>
                                        <textarea id="content" name="content" class="textarea" placeholder="Place some text here" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="files">Thumbnail (554 * 544px)</label>


                                            <div class="grid-col">
                                                <img src="" style="width:100%;margin:20px auto;" id="imaget">
                                            </div>

                                            <div class="custom-file">
                                                <input type="file" name="pimgt" accept="image/x-png,image/gif,image/jpeg" class="custom-file-input" id="filest">
                                                <label class="custom-file-label" for="exampleInputFile">Choose
                                                    file</label>
                                            </div>

                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="files">Cover image (1280 * 650px)</label>
                                            <div class="grid-col">
                                                <img src="" style="width:100%;margin:20px auto;" id="image">
                                            </div>

                                            <div class="custom-file">
                                                <input type="file" name="pimg" accept="image/x-png,image/gif,image/jpeg" class="custom-file-input" id="files">
                                                <label class="custom-file-label" for="exampleInputFile">Choose
                                                    file</label>
                                            </div>

                                        </div>

                                        <div class="form-group col-md-4" style="display:none">
                                            <label for="files">Menu image (1280 * 650px)</label>
                                            <div class="grid-col">
                                                <img src="" style="width:100%;margin:20px auto;" id="image">
                                            </div>

                                            <div class="custom-file">
                                                <input type="file" name="mimg" accept="image/x-png,image/gif,image/jpeg" class="custom-file-input" id="filesm">
                                                <label class="custom-file-label" for="exampleInputFile">Choose
                                                    file</label>
                                            </div>

                                        </div>


                                    </div>
                                </div>

                                <!-- /.card-body -->

                                <div class="card-footer">
                                    <div id="msg"></div>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>

                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            <!-- /.modal -->
            <div id="show_data1"></div>

            <div class="modal updatemodal" id="update">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit insight</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="post" id="upload_form1" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="title">Title</label>
                                                <input type="text" class="form-control" name="title1" value="" id="title1" placeholder="Enter title">
                                            </div>

                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Geography</label>
                                                <select class="select2bs4" multiple="multiple" name="geography1[]" id="geography1" data-placeholder="Select country" style="width: 100%;">
                                                    <option value="Global">Global</option>
                                                    <option value="India">India</option>
                                                    <option value="USA">USA</option>
                                                    <option value="UK">UK</option>
                                                    <option value="Singapore">Singapore</option>
                                                    <option value="UAE">UAE</option>
                                                    <option value="Canada">Canada</option>
                                                    <option value="Australia">Australia</option>
                                                    <option value="Hongkong">Hongkong</option>
                                                    <option value="Africa">Africa</option>
                                                </select>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="title">Blog link you want</label>
                                                <input type="text" class="form-control" name="link1" id="link1" placeholder="Enter link">
                                            </div>

                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Services</label>
                                                <select class="select2bs4" multiple="multiple" name="services1[]" id="services1" data-placeholder="Select services" style="width: 100%;">
                                                            
                                                <?php foreach ($fetchnavmainservices as $mainservice => $subservice) { ?>
                                                    <option value="<?php echo $mainservice; ?>"><?php  echo $subservice[0]->service_display_name; ?></option>
                                                <?php } ?>
                                                </select>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="form-group">

                                        <input type="checkbox" name="featuredcontent1" value="1" id="featuredcontent1">
                                        Show on homepage
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="update_meta_title">Meta Title</label>
                                                <input type="text" class="form-control" name="meta_title1" id="update_meta_title">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="update_meta_description">Meta Description</label>
                                                <input type="text" class="form-control" name="meta_description1" id="update_meta_description">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="update_meta_keywords">Meta Keywords</label>
                                                <input type="text" class="form-control" name="meta_keywords" id="update_meta_keywords">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="update_related_blogs">Related Blogs</label>
                                        <input type="text" class="form-control" name="related_blogs" id="update_related_blogs">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="title">Uploaded date</label>
                                                <input type="datetime-local" class="form-control" name="datetoday1" id="datetoday1" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="title">Updated date</label>
                                                <input type="datetime-local" class="form-control" name="updateddate" id="updateddate">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="title">Short description</label>
                                        <textarea type="text" class="form-control" name="short1" maxlength="183" id="short1" placeholder="Enter short description" style="width: 100%; height: 100px;"></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="content">Content</label>
                                        <div class="col-md-12" id="contentarea" style="padding:0px;">

                                        </div>
                                        <textarea id="content1" name="content1" class="textarea1" placeholder="Place some text here" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="files">Thumbnail (554 * 544px)</label>
                                            <div class="grid-col" id="thumbimg">
                                                <div class="col-md-12">

                                                </div>

                                            </div>

                                            <div class="custom-file">
                                                <input type="file" name="pimg1" accept="image/x-png,image/gif,image/jpeg" class="custom-file-input" id="files1">
                                                <input type="text" hidden name="img1">
                                                <input type="text" hidden name="blogid">
                                                <label class="custom-file-label" for="exampleInputFile">Choose
                                                    file</label>
                                            </div>


                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="files">Cover image (1280 * 650px)</label>
                                            <div class="grid-col" id="coverimg">
                                                <div class="col-md-12">

                                                </div>
                                            </div>

                                            <div class="custom-file">
                                                <input type="file" name="pimgt1" accept="image/x-png,image/gif,image/jpeg" class="custom-file-input" id="filest1">
                                                <input type="text" hidden name="img11">
                                                <label class="custom-file-label" for="exampleInputFile">Choose
                                                    file</label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4" style="display:none">
                                            <label for="files">Menu image (1280 * 650px)</label>
                                            <div class="grid-col" id="menuimg">
                                                <div class="col-md-12">

                                                </div>
                                            </div>

                                            <div class="custom-file">
                                                <input type="file" name="mimg1" accept="image/x-png,image/gif,image/jpeg" class="custom-file-input" id="filesm1">
                                                <input type="text" id="img111" hidden name="img111">
                                                <label class="custom-file-label" for="exampleInputFile">Choose
                                                    file</label>
                                            </div>
                                        </div>

                                    </div>
                                </div>



                                <div class="card-footer">
                                    <div id="msg1"></div>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>

            </div>
            <!-- /.modal -->
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <?php include_once('footer.php') ?>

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
        var base_url = '<?php 
                         $parsed_url = parse_url(base_url()); 
                         echo $parsed_url["scheme"] . "://" . $parsed_url["host"]; 
                          ?>';

        $(document).ready(function() {
            window.history.replaceState('', '', window.location.href)
            //datatables
            table = $('#example1').DataTable({

                "processing": true, //Feature control the processing indicator.
                "serverSide": true, //Feature control DataTables' server-side processing mode.
                "order": [], //Initial no order.

                // Load data for the table's content from an Ajax source
                "ajax": {
                    "url": "<?php echo site_url('admin/blogfetch') ?>",
                    "type": "POST"
                },

                //Set column definition initialisation properties.
                "columnDefs": [{
                        "targets": [-1], //last column
                        "orderable": false, //set not orderable
                    },
                    {
                        "targets": [-3], //2 last column (photo)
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
            $("input").change(function() {
                $(this).parent().parent().removeClass('has-error');
                $(this).next().empty();
            });
            $("textarea").change(function() {
                $(this).parent().parent().removeClass('has-error');
                $(this).next().empty();
            });
            $("select").change(function() {
                $(this).parent().parent().removeClass('has-error');
                $(this).next().empty();
            });

        });




        function edit_blog(id) {
            $('#upload_form1')[0].reset(); // reset form on modals

            //Ajax Load data from ajax
            $.ajax({
                url: "<?php echo site_url('admin/fetchblogdata') ?>/" + id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {

                    var str = data.uploaded;
                    var date = (str.split(' ').join('T'));
                    var str1 = data.created;
                    var date1 = (str1.split(' ').join('T'));
                    $('.textarea1').summernote('code', '' + data.content + '');
                    
                    var valoresArea = data.geography;
                    var selectedItems = [];
                    var arrayArea = valoresArea.split(',');
                    selectedItems.push(arrayArea);
                    $('#geography1').select2('val', selectedItems);

                    var selectedServices = [];
                    var arrayServices = data.services && data.services.split(',');
                    selectedServices.push(arrayServices);
                    $('#services1').select2('val', selectedServices);


                    $('[name="blogid"]').val(data.blogid);
                    $('[name="title1"]').val(data.title);
                    $('[name="datetoday1"]').val(date);
                    $('[name="updateddate"]').val(date1);
                    $('[name="link1"]').val(data.link);
                    $('[name="short1"]').val(data.short);
                    $('[name="img1"]').val(data.thumbimg);
                    $('[name="img11"]').val(data.coverimg);
                    $('[name="img111"]').val(data.menuimg);
                    $('[name="meta_title1"]').val(data.meta_title);
                    $('[name="meta_description1"]').val(data.meta_description);
                    $('[name="meta_keywords1"]').val(data.meta_keywords);
                    $('[name="related_blogs1"]').val(data.related_blogs);
                    $('#update').modal('show'); // show bootstrap modal when complete loaded
                    $('.modal-title').text('Edit Blog'); // Set title to Bootstrap modal title

                    if (data.featuredcontent == '1') {
                        $('[name="featuredcontent1"]').prop('checked', true);
                    } else {
                        $('[name="featuredcontent1"]').prop('checked', false);
                    }


                    if (data.thumbimg) {
                        $('#thumbimg div').html('<img src="' + base_url + 'assets/img/blog/' + data.blogid + '/' + data.thumbimg + '" style="width:50%;margin:20px auto;" id="image1">'); // show photo photo

                    } else {
                        $('#thumbimg div').html('<img style="width:50%;margin:20px auto;" id="image1"></img>');
                    }



                    if (data.coverimg) {
                        $('#coverimg div').html('<img src="' + base_url + 'assets/img/blog/' + data.blogid + '/' + data.coverimg + '" style="width:50%;margin:20px auto;" id="imaget1">'); // show photo photo

                    } else {
                        $('#coverimg div').html('<img style="width:50%;margin:20px auto;" id="imaget1"></img>');
                    }

                    if (data.menuimg) {
                        $('#menuimg div').html('<img src="' + base_url + 'assets/img/blog/' + data.blogid + '/' + data.menuimg + '" style="width:50%;margin:20px auto;" id="imagem1">'); // show photo photo

                    } else {
                        $('#menuimg div').html('<img style="width:50%;margin:20px auto;" id="imagem1"></img>');
                    }



                },
            });
        }

        function reload_table() {
            table.ajax.reload(null, false); //reload datatable ajax 
        }
    </script>

    <script>
        $('#upload_form').on('submit', function(e) {
            if ($('#title').val() == "" || $('#datetoday').val() == "" || $('#link').val() == "" || $('#short').val() == "" || $('#content').val() == "" || $('#geography').children("option:selected").val() == "" || $('#files').val() == "" || $('#filest').val() == "") {
                $("#msg").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Please fill all the fields</strong></div>');
                setTimeout(function() {
                    $(".alert").fadeTo(100, 0).slideUp(100, function() {
                        $(this).remove();
                    });
                }, 2000);
                e.preventDefault();
            } else {
                e.preventDefault();
                $.ajax({
                    url: "<?php echo base_url(); ?>admin/addblog",
                    method: "POST",
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    dataType: "JSON",
                    processData: false,
                    success: function(data) {
                        if ((data.message) == "success") {

                            $('#upload_form')[0].reset();
                            $('#image').attr('src','');
                            $('#imaget').attr('src','');
                            
                            $('.textarea').summernote('reset');
                            $('#addnew').modal('hide');


                            $("#msgs").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Insight uploaded successfully</strong></div>');
                            setTimeout(function() {
                                $(".alert").fadeTo(500, 0).slideUp(500, function() {
                                    $(this).remove();
                                });
                            }, 3000);
                            reload_table();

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

            }
        });
    </script>
    <script>
        $('#upload_form1').on('submit', function(e) {
            if ($('#title1').val() == "" || $('#link1').val() == "" || $('#short1').val() == "" || $('#content1').val() == "" || $('#geography1').children("option:selected").val() == "") {
                $("#msg1").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Please fill all the fields</strong></div>');
                setTimeout(function() {
                    $(".alert").fadeTo(100, 0).slideUp(100, function() {
                        $(this).remove();
                    });
                }, 2000);
                e.preventDefault();
            } else {
                e.preventDefault();
                $.ajax({
                    url: "<?php echo base_url(); ?>admin/updateblog",
                    method: "POST",
                    data: new FormData(this),
                    contentType: false,
                    cache: true,
                    processData: false,
                    dataType: "JSON",
                    success: function(data) {

                        if (data.status) {
                            $('#upload_form1')[0].reset();
                            $('#update').modal('hide');
                            reload_table();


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

            }
        });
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
        function deleteblog(blogid) {
            if (confirm('Are you sure delete this blog?')) {
                $.ajax({
                    url: "<?php echo base_url(); ?>admin/deleteblog",
                    type: "POST",
                    data: {
                        'blogid': blogid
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
        function enable(enable, blogid) {

            $.ajax({
                url: "<?php echo base_url(); ?>admin/blogstatus",
                type: "POST",
                data: {
                    'status': enable,
                    'blogid': blogid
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
        document.getElementById("filesm").onchange = function() {
            var reader = new FileReader();

            reader.onload = function(e) {
                // get loaded data and render thumbnail.
                document.getElementById("imagem").src = e.target.result;
            };

            // read the image file as a data URL.
            reader.readAsDataURL(this.files[0]);
        };
    </script>
    <script type="text/javascript">
        document.getElementById("filesm1").onchange = function() {
            var reader = new FileReader();
            reader.fileName = this.files[0].name;
            reader.onload = function(e) {
                // get loaded data and render thumbnail.
                document.getElementById("imagem1").src = e.target.result;
                document.getElementById("img111").value = this.fileName;
                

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
        $(function() {
            // Summernote
            $('.textarea').summernote({
                fontNames: ['GT-Walsheim-Pro-Medium'],
                fontNamesIgnoreCheck: ['GT-Walsheim-Pro-Medium'],
                fontSizes: ['10', '11', '12', '14', '16', '18', '24', '36', '48'],
                styleTags: [
                    'p',
                    {
                        title: 'Blockquote',
                        tag: 'blockquote',
                        className: 'blockquote',
                        value: 'blockquote'
                    },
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
        $(function() {
            // Summernote
            $('.textarea1').summernote({
                fontNames: ['GT-Walsheim-Pro-Medium'],
                fontNamesIgnoreCheck: ['GT-Walsheim-Pro-Medium'],
                fontSizes: ['10', '11', '12', '14', '16', '18', '24', '36', '48'],
                styleTags: [
                    'p',
                    {
                        title: 'Blockquote',
                        tag: 'blockquote',
                        className: 'blockquote',
                        value: 'blockquote'
                    },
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
        $(function() {
            //Initialize Select2 Elements
            $('.select2').select2()

            //Initialize Select2 Elements
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })

            //Datemask dd/mm/yyyy
            $('#datemask').inputmask('dd/mm/yyyy', {
                'placeholder': 'dd/mm/yyyy'
            })
            //Datemask2 mm/dd/yyyy
            $('#datemask2').inputmask('mm/dd/yyyy', {
                'placeholder': 'mm/dd/yyyy'
            })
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
            $('#daterange-btn').daterangepicker({
                    ranges: {
                        'Today': [moment(), moment()],
                        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                        'This Month': [moment().startOf('month'), moment().endOf('month')],
                        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                    },
                    startDate: moment().subtract(29, 'days'),
                    endDate: moment()
                },
                function(start, end) {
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

            $("input[data-bootstrap-switch]").each(function() {
                $(this).bootstrapSwitch('state', $(this).prop('checked'));
            });

        })
    </script>
</body>

</html>