var base_url= $('#baseurl').val();
(function ($) {
 "use strict";
	$(document).ready(function() {
    	
		$('#order-table').DataTable({
        ajax     :  base_url+"Order/GetAllOrder",  
           "columns"     :     [  
               {     "data"     :     "srno"       }, 
                {     "data"     :     "orderid"       },  
                {     "data"     :     "chemist_id"     },
                {     "data"     :     "total_amount"        },  
                {     "data"     :     "total_quantiity"     },  
                {     "data"     :     "emp_id"       },  
                {     "data"     :     "visit_date"       },
                {
                    mRender: function (data, type, row)
                    {
    
                          
                      return "<button type='button' class='btn btn-info waves-effect' onclick='OrderDetails(\""+ row['orderid'] +"\",\""+ row['emp_id'] +"\")' data-toggle='modal' data-target='#myModaltwo'>View</button>"
                    }
                },
             {
                mRender: function (data, type, row)
                {
                    if(row['status']=='pending')
                    {
                        return "<div class='col-lg-3 col-md-4 col-sm-5 col-xs-12' id='"+ row['orderid'] +"'>"+
                      "<div class='dropdown'>"+
                      "<button class='btn btn-secondary dropdown-toggle' type='button' data-toggle='dropdown'>Pending"+
                      "<span class='caret'></span></button>"+
                      "<ul class='dropdown-menu'>"+
                        "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ row['orderid'] +"\",\"processing\")'>Processing</button></li>"+
                        "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ row['orderid'] +"\",\"completed\")'>Completed</button></li>"+
                      "</ul>"+
                    "</div>"
                        
                        // return '<button type="button" class="btn btn-warning waves-effect">Pending</button>'
                    }
                    if(row['status']=='completed')
                    {
                        return "<div class='col-lg-3 col-md-4 col-sm-5 col-xs-12' id='"+ row['orderid'] +"'>"+
                      "<div class='dropdown'>"+
                      "<button class='btn btn-success dropdown-toggle' type='button' data-toggle='dropdown'>Completed"+
                      "<span class='caret'></span></button>"+
                      "<ul class='dropdown-menu'>"+
                         "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ row['orderid'] +"\",\"pending\")'>Pending</button></li>"+
                        "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ row['orderid'] +"\",\"processing\")'>Processing</button></li>"+
                      "</ul>"+
                    "</div>"+
                    "</div>"
                        
                        // return '<button type="button" class="btn btn-warning waves-effect">Pending</button>'
                    }
                    
                    if(row['status']=='processing'||row['status']=='Processing')
                    {
                        return "<div class='col-lg-3 col-md-4 col-sm-5 col-xs-12' id='"+ row['orderid'] +"'>"+
                      "<div class='dropdown'>"+
                      "<button class='btn btn-primary dropdown-toggle' type='button' data-toggle='dropdown'>Processing"+
                      "<span class='caret'></span></button>"+
                      "<ul class='dropdown-menu'>"+
                         "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ row['orderid'] +"\",\"pending\")'>Pending</button></li>"+
                        "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ row['orderid'] +"\",\"completed\")'>Completed</button></li>"+
                      "</ul>"+
                    "</div>"+
                    "</div>"
                        
                        // return '<button type="button" class="btn btn-warning waves-effect">Pending</button>'
                    }
                     
                    else
                    {

                        return "<button type='button' class='btn btn-info waves-effect'>"+row['status']+"</button>"
                    }
                    
                }
            },
            {
                mRender: function (data, type, row)
                {
                    if(row['invoice']=='YES')
                    {
                      return "<button type='button' class='btn btn-info waves-effect' onclick='ViewInvoice(\""+ row['invoice_img'] +"\")' data-toggle='modal' data-target='#ModalImg'>View Invoice</button>"

                        //return "<button type='button' class='btn btn-success waves-effect'>View Invoice</button>"
                    }
                    else
                    {

                        return "<button type='button' class='btn btn-danger waves-effect'>Invoice Pending</button>"
                    }
                    
                }
            }
           ]  
        });
        
        
        $('#chemist-table').DataTable({
        ajax     :  base_url+"Chemist/GetAllChemist",  
           "columns"     :     [  
                {     "data"     :     "srno"       },
                {     "data"     :     "id"       },  
                {     "data"     :     "shop_name"     },
                {     "data"     :     "chemist_name"        },  
                {     "data"     :     "category"     },
                {     "data"     :     "state"     },  
                {     "data"     :     "pincode"       },
                {     "data"     :     "registered_by"       }
               
           ]  
        });
        
        
        $('#cgm-table').DataTable({
        ajax     :  base_url+"Cgm/GetAllPlanned",  
           "columns"     :     [  
                {     "data"     :     "srno"       },
                {     "data"     :     "user_id"     },  
                {     "data"     :     "cgmid"       },  
                {     "data"     :     "planned_date"     },
                {     "data"     :     "execution"        },  
                {     "data"     :     "no_of_customer"     },
                {
                     mRender: function (data, type, row)
                    {
                        if(row['cgm_image']=="Pending")
                        {
                            return "Pending"
                        }
                        else
                        {
                            //  return "<button type='button' class='btn btn-info waves-effect' onclick='ViewInvoice(\""+ row['invoice_img'] +"\")' data-toggle='modal' data-target='#ModalImg'>View Invoice</button>"
                            return "<img src='"+ row['cgm_image'] +"' onclick='CgmInvoice(\""+ row['cgm_image'] +"\")' data-toggle='modal' data-target='#CgmImg'>"
                        }
                      
                    }
                }
               
           ]  
        });
        
        $('#employee-table').DataTable({
        ajax     :  base_url+"Employee/getAllEmployee",  
           "columns"     :     [  
                {     "data"     :     "empid"       },  
                {     "data"     :     "empname"     },
                {     "data"     :     "emp_state"        },  
                {     "data"     :     "emp_territory"     },
                {     "data"     :     "emp_mobile"     },  
                {     "data"     :     "emp_team"       },
                {     "data"     :     "orders"       },
                {     "data"     :     "visit"       },
                {     "data"     :     "chemist"       },
                {
                     mRender: function (data, type, row)
                    {
                            return "<button type='button' class='btn btn-info waves-effect' onclick='ResetPassword(\""+ row['emp_mobile'] +"\",\""+ row['empid'] +"\")' data-toggle='modal' data-target='#ModalImg'>Reset Password</button>"
                            //return "<img src='"+ row['cgm_image'] +"' onclick='CgmInvoice(\""+ row['cgm_image'] +"\")' data-toggle='modal' data-target='#CgmImg'>"
                        
                      
                    }
                }
               
           ]  
        });
 
         $('#brandtable').DataTable({
        ajax     :  base_url+"Product/GetProductWeb",  
           "columns"     :     [  
                {     "data"     :     "id"       },  
                {     "data"     :     "product_name"     },
                {     "data"     :     "pack"        },  
                {     "data"     :     "product_price"     },
                {     "data"     :     "ptr"     },  
                {     "data"     :     "id"       }
               
           ]  
        });
        
        
        $("#exportToExcel").click(function(e){
                var table = $(this).prev('.table2excel');
            	if(table && table.length){
            		var preserveColors = (table.hasClass('table2excel_with_colors') ? true : false);
            		$(table).table2excel({
            			exclude: ".noExl",
            			name: "Excel Document Name",
            			filename: "ORDERS AND INVOICE REPORT.xls",
            			fileext: ".xls",
            			exclude_img: true,
            			exclude_links: true,
            			exclude_inputs: true,
            			preserveColors: preserveColors
            		});
            	}  
					
				});
				
				
				$("#enddate").change(function(){
                    var startdate=$("#startdate").val();
                    var enddate=$("#enddate").val();
                    $.ajax({
                    type:'POST',
                    url:base_url+'Order/GetAllOrderRange',
                    dataType: "json",
                    data:{startdate:startdate,enddate:enddate},
                    success:function(data){
                    if(data.count>0)
                    {
                        $(".exporttoexcel").show();
                    }
                    else
                    {
                        $(".exporttoexcel").hide();
                    }
                    $("#tablebody2").empty();
                    console.log(data.data);
                     $.each(data.data, function(){
                        $("#tablebody2").append(
                            "<tr>"+
                            "<td>"+this['srno']+"</td>"+
                            "<td>"+this['empname']+"</td>"+
                            "<td>"+this['emp_mobile']+"</td>"+
                            "<td>"+this['emp_id']+"</td>"+
                            "<td>"+this['emp_state']+"</td>"+
                            "<td>"+this['emp_territory']+"</td>"+
                            "<td>"+this['emp_team']+"</td>"+
                            "<td>"+this['registered_on']+"</td>"+
                            "<td>"+this['chemist_id']+"</td>"+
                            "<td>"+this['category']+"</td>"+
                            "<td>"+this['shop_name']+"</td>"+
                            "<td>"+this['chemist_name']+"</td>"+
                            "<td>"+this['phone_number']+"</td>"+
                            "<td>"+this['shop_address']+"</td>"+
                            "<td>"+this['state']+"</td>"+
                            "<td>"+this['pincode']+"</td>"+
                            "<td>"+this['dob']+"</td>"+
                            "<td>"+this['anniversary']+"</td>"+
                            "<td>"+this['visit_date']+"</td>"+
                            "<td>"+this['order_booked_via']+"</td>"+
                            "<td>"+this['product2']+"</td>"+
                            "<td>"+this['product3']+"</td>"+
                            "<td>"+this['product4']+"</td>"+
                            "<td>"+this['product5']+"</td>"+
                            "<td>"+this['product6']+"</td>"+
                            "<td>"+this['total_quantiity']+"</td>"+
                            "<td>"+this['total_amount']+"</td>"+
                            "<td>"+this['invoice']+"</td>"+
                            "<td>"+this['invoice_img']+"</td>"+
                            "<td>"+this['invoice_description']+"</td>"+
                          "</tr>");
            
                     });
                     
                     
                          
                    }
                    });
                });
                
                
                
                $("#startdate").change(function(){
                    
                    var startdate=$("#startdate").val();
                    var enddate=$("#enddate").val();
                    $.ajax({
                    type:'POST',
                    url:base_url+'Order/GetAllOrderRange',
                    dataType: "json",
                    data:{startdate:startdate,enddate:enddate},
                    success:function(data){
                    if(data.count>0)
                    {
                        $(".exporttoexcel").show();
                    }
                    else
                    {
                        $(".exporttoexcel").hide();
                    }
                    $("#tablebody2").empty();
                    console.log(data.data);
                     $.each(data.data, function(){
                        $("#tablebody2").append(
                            "<tr>"+
                            "<td>"+this['srno']+"</td>"+
                            "<td>"+this['empname']+"</td>"+
                            "<td>"+this['emp_mobile']+"</td>"+
                            "<td>"+this['emp_id']+"</td>"+
                            "<td>"+this['emp_state']+"</td>"+
                            "<td>"+this['emp_territory']+"</td>"+
                            "<td>"+this['emp_team']+"</td>"+
                            "<td>"+this['registered_on']+"</td>"+
                            "<td>"+this['chemist_id']+"</td>"+
                            "<td>"+this['category']+"</td>"+
                            "<td>"+this['shop_name']+"</td>"+
                            "<td>"+this['chemist_name']+"</td>"+
                            "<td>"+this['phone_number']+"</td>"+
                            "<td>"+this['shop_address']+"</td>"+
                            "<td>"+this['state']+"</td>"+
                            "<td>"+this['pincode']+"</td>"+
                            "<td>"+this['dob']+"</td>"+
                            "<td>"+this['anniversary']+"</td>"+
                            "<td>"+this['visit_date']+"</td>"+
                            "<td>"+this['order_booked_via']+"</td>"+
                            "<td>"+this['product2']+"</td>"+
                            "<td>"+this['product3']+"</td>"+
                            "<td>"+this['product4']+"</td>"+
                            "<td>"+this['product5']+"</td>"+
                            "<td>"+this['product6']+"</td>"+
                            "<td>"+this['total_quantiity']+"</td>"+
                            "<td>"+this['total_amount']+"</td>"+
                            "<td>"+this['invoice']+"</td>"+
                            "<td>"+this['invoice_img']+"</td>"+
                            "<td>"+this['invoice_description']+"</td>"+
                          "</tr>");
            
                     });
                          
                    }
                    });
                });
				
				
				
				$("#tablebody2").empty();
                    var startdate=$("#startdate").val();
                    var enddate=$("#enddate").val();
                    $.ajax({
                    type:'POST',
                    url:base_url+'Order/GetAllOrderRange',
                    dataType: "json",
                    data:{startdate:startdate,enddate:enddate},
                    success:function(data){
                    if(data.count>0)
                    {
                        $(".exporttoexcel").show();
                    }
                    else
                    {
                        $(".exporttoexcel").hide();
                    }
                 
                    console.log(data.data);
                     $.each(data.data, function(){
                        $("#tablebody2").append(
                            "<tr>"+
                            "<td>"+this['srno']+"</td>"+
                            "<td>"+this['empname']+"</td>"+
                            "<td>"+this['emp_mobile']+"</td>"+
                            "<td>"+this['emp_id']+"</td>"+
                            "<td>"+this['emp_state']+"</td>"+
                            "<td>"+this['emp_territory']+"</td>"+
                            "<td>"+this['emp_team']+"</td>"+
                            "<td>"+this['registered_on']+"</td>"+
                            "<td>"+this['chemist_id']+"</td>"+
                            "<td>"+this['category']+"</td>"+
                            "<td>"+this['shop_name']+"</td>"+
                            "<td>"+this['chemist_name']+"</td>"+
                            "<td>"+this['phone_number']+"</td>"+
                            "<td>"+this['shop_address']+"</td>"+
                            "<td>"+this['state']+"</td>"+
                            "<td>"+this['pincode']+"</td>"+
                            "<td>"+this['dob']+"</td>"+
                            "<td>"+this['anniversary']+"</td>"+
                            "<td>"+this['orderid']+"</td>"+
                            "<td>"+this['visit_date']+"</td>"+
                            "<td>"+this['order_booked_via']+"</td>"+
                            "<td>"+this['product2']+"</td>"+
                            "<td>"+this['product3']+"</td>"+
                            "<td>"+this['product4']+"</td>"+
                            "<td>"+this['product5']+"</td>"+
                            "<td>"+this['product6']+"</td>"+
                            "<td>"+this['total_quantiity']+"</td>"+
                            "<td>"+this['total_amount']+"</td>"+
                            "<td>"+this['invoice']+"</td>"+
                            "<td>"+this['invoice_img']+"</td>"+
                            "<td>"+this['invoice_description']+"</td>"+
                          "</tr>");

                     });
                     
                     
                    $('#enddate').val(data.currentdate);
                          
                    }
                    });
				
				$("#export-chemist-Excel").click(function(e){
					var table = $(this).prev('.table-chemist-excel');
					if(table && table.length){
						var preserveColors = (table.hasClass('table-chemist-excel_with_colors') ? true : false);
						$(table).table2excel({
							exclude: ".noExl",
							name: "Excel Document Name",
							filename: "LIST OF REGISTERED MEDICAL STORES.xls",
							fileext: ".xls",
							exclude_img: true,
							exclude_links: true,
							exclude_inputs: true,
							preserveColors: preserveColors
						});
					}
				});
        
        
        
            $("#export-cgm-Excel").click(function(e){
					var table = $(this).prev('.table-cgm-excel');
					if(table && table.length){
						var preserveColors = (table.hasClass('table-cgm-excel_with_colors') ? true : false);
						$(table).table2excel({
							exclude: ".noExl",
							name: "Excel Document Name",
							filename: "LIST OF ALL CGM.xls",
							fileext: ".xls",
							exclude_img: true,
							exclude_links: true,
							exclude_inputs: true,
							preserveColors: preserveColors
						});
					}
				});
        
        
        
        






        


$("#tablebodycgm").empty();
       $.ajax({
        type:'POST',
        url:base_url+'Cgm/GetAllPlanned',
        dataType: "json",
        data:{},
        success:function(data){
     
          console.log(data.data);
         $.each(data.data, function(){
            $("#tablebodycgm").append(


                "<tr>"+
                "<td>"+this['srno']+"</td>"+
                "<td>"+this['empname']+"</td>"+
                "<td>"+this['emp_mobile']+"</td>"+
                "<td>"+this['emp_id']+"</td>"+
                "<td>"+this['emp_state']+"</td>"+
                "<td>"+this['emp_territory']+"</td>"+
                "<td>"+this['emp_team']+"</td>"+
                "<td>"+this['chemist_id']+"</td>"+
                "<td>"+this['planned_date']+"</td>"+
                "<td>"+this['execution']+"</td>"+
                "<td>"+this['no_of_customer']+"</td>"+
                "<td>"+this['cgm_image']+"</td>"+
              "</tr>");
          

          
    });
        
        
        // $('#ex').html("Total &nbsp;&nbsp₹&nbsp"+data.total_amount);
        // $('#shopname').html(data.shop_name)
        // $('#address').html(data.phone_number+"<br>"+data.shop_address+"<br>")

    }
});









$("#tablebodychemist").empty();
           $.ajax({
            type:'POST',
            url:base_url+'Chemist/GetAllChemist',
            dataType: "json",
            data:{},
            success:function(data){
         
              console.log(data.data);
             $.each(data.data, function(){
                $("#tablebodychemist").append(


                    "<tr>"+
                    "<td>"+this['srno']+"</td>"+
                    "<td>"+this['empname']+"</td>"+
                    "<td>"+this['emp_mobile']+"</td>"+
                    "<td>"+this['emp_id']+"</td>"+
                    "<td>"+this['emp_state']+"</td>"+
                    "<td>"+this['emp_territory']+"</td>"+
                    "<td>"+this['emp_team']+"</td>"+
                    "<td>"+this['registered_on']+"</td>"+
                    "<td>"+this['id']+"</td>"+
                    "<td>"+this['category']+"</td>"+
                    "<td>"+this['shop_name']+"</td>"+
                    "<td>"+this['chemist_name']+"</td>"+
                    "<td>"+this['phone_number']+"</td>"+
                    "<td>"+this['shop_address']+"</td>"+
                    "<td>"+this['state']+"</td>"+
                    "<td>"+this['pincode']+"</td>"+
                    "<td>"+this['dob']+"</td>"+
                    "<td>"+this['anniversary']+"</td>"+
                  "</tr>");
              

              
        });
        
        
        // $('#ex').html("Total &nbsp;&nbsp₹&nbsp"+data.total_amount);
        // $('#shopname').html(data.shop_name)
        // $('#address').html(data.phone_number+"<br>"+data.shop_address+"<br>")

    }
});
        
 
});
	
	
 
	
	
	
	
	


	
 
})(jQuery); 

function OrderDetails(orderid,userid){
           $("#tablebody1").empty();
           $.ajax({
            type:'POST',
            url:base_url+'Order/GetSummaryItem',
            dataType: "json",
            data:{orderid:orderid,userid:userid},
            success:function(data){
         
              console.log(data.data);
             $.each(data.data, function(){
                $("#tablebody1").append(


                    "<tr>"+
                    "<td>"+this['product_name']+"</td>"+
                    "<td>"+this['item_price']+"</td>"+
                    "<td>"+this['cart_quantity']+"</td>"+
                    "<td>"+this['amount']+"</td>"+
                
                  "</tr>");
              

              
        });
        
        
        $('#ex').html("Total &nbsp;&nbsp₹&nbsp"+data.total_amount);
        $('#shopname').html(data.shop_name)
        $('#address').html(data.phone_number+"<br>"+data.shop_address+"<br>")

    }
});
        
}


function ResetPassword(phone,userid){
           $("#tablebody1").empty();
           $.ajax({
            type:'POST',
            url:base_url+'Employee/ResetPassword',
            dataType: "json",
            data:{phone:phone,userid:userid},
            success:function(data){
            console.log(data.data);
            swal("Password Reset Successfully", "", "success");
        
        // $('#ex').html("Total &nbsp;&nbsp₹&nbsp"+data.total_amount);
        // $('#shopname').html(data.shop_name)
        // $('#address').html(data.phone_number+"<br>"+data.shop_address+"<br>")

    }
});
        
}

function ViewInvoice(url){
    
    document.getElementById('invoiceurl').src=url
}

function CgmInvoice(url){
    
    document.getElementById('cgmurl').src=url
}

function UpdateStatus(orderid,status){
    
           $.ajax({
            type:'POST',
            url:base_url+'Order/UpdateStatus',
            dataType: "json",
            data:{orderid:orderid,status:status},
            success:function(data){
            console.log(data.message);
            
            if(status=='processing')
            {
                $("#"+orderid).html("<div class='dropdown'>"+
                      "<button class='btn btn-primary dropdown-toggle' type='button' data-toggle='dropdown'>Processing"+
                      "<span class='caret'></span></button>"+
                      "<ul class='dropdown-menu'>"+
                         "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ orderid +"\",\"pending\")'>Pending</button></li>"+
                        "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ orderid +"\",\"completed\")'>Completed</button></li>"+
                      "</ul>"+
                    "</div>");
            }
            
            else if(status=='pending')
            {
                $("#"+orderid).html("<div class='dropdown'>"+
                      "<button class='btn btn-secondary dropdown-toggle' type='button' data-toggle='dropdown'>Pending"+
                      "<span class='caret'></span></button>"+
                      "<ul class='dropdown-menu'>"+
                         "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ orderid +"\",\"processing\")'>Processing</button></li>"+
                        "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ orderid +"\",\"completed\")'>Completed</button></li>"+
                      "</ul>"+
                    "</div>");
            }
            
            else if(status=='completed')
            {
                $("#"+orderid).html("<div class='dropdown'>"+
                      "<button class='btn btn-success dropdown-toggle' type='button' data-toggle='dropdown'>Completed"+
                      "<span class='caret'></span></button>"+
                      "<ul class='dropdown-menu'>"+
                         "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ orderid +"\",\"processing\")'>Processing</button></li>"+
                        "<li ><button style='width:100%;border:none;height:30px;bakground:none' onclick='UpdateStatus(\""+ orderid +"\",\"completed\")'>Completed</button></li>"+
                      "</ul>"+
                    "</div>");
            }
            
             
    }
});
}

