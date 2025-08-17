/**
 * View Prescription Modal JavaScript
 * Handles view prescription modal functionality with multilingual support
 */

jQuery(document).ready(function($) {
    console.log('View Prescription Modal JS loaded successfully');
    
    // Check if doccure_view_obj is available
    if (typeof doccure_view_obj === 'undefined') {
        console.error('doccure_view_obj is not defined');
        return;
    }
    
    console.log('doccure_view_obj found:', doccure_view_obj);
    
    // View prescription button click
    $(document).on('click', '.view-prescription-btn', function(e) {
        e.preventDefault();
        console.log('View prescription button clicked');
        
        var bookingId = $(this).data('booking-id');
        var modal = $('#view_prescription_modal');
        
        console.log('Booking ID:', bookingId);
        console.log('Modal found:', modal.length > 0);
        
        if (!bookingId) {
            console.error('Booking ID not found');
            return;
        }
        
        // Show loading state
        modal.find('.prescription-loading').show();
        modal.find('.prescription-content').hide();
        
        // Show modal
        modal.modal('show');
        
        // Load prescription content via AJAX
        $.ajax({
            url: doccure_view_obj.ajax_url,
            type: 'POST',
            data: {
                action: 'doccure_get_view_prescription_content',
                booking_id: bookingId,
                security: doccure_view_obj.ajax_nonce
            },
            success: function(response) {
                console.log('AJAX Response:', response);
                modal.find('.prescription-loading').hide();
                modal.find('.prescription-content').show();
                
                if (response.type === 'success') {
                    modal.find('.prescription-details').html(response.prescription_html);
                    // Show print button
                    modal.find('.print-prescription').show();
                } else {
                    modal.find('.prescription-details').html('<div class="alert alert-danger">' + response.message + '</div>');
                }
            },
            error: function(xhr, status, error) {
                modal.find('.prescription-loading').hide();
                modal.find('.prescription-content').show();
                modal.find('.prescription-details').html('<div class="alert alert-danger">' + 
                    (typeof doccure_view_obj !== 'undefined' && doccure_view_obj.error_message ? 
                     doccure_view_obj.error_message : 'Error loading prescription details') + '</div>');
            }
        });
    });
    
    // Modal close event
    $('#view_prescription_modal').on('hidden.bs.modal', function() {
        // Clear modal content when closed
        $(this).find('.prescription-details').empty();
        $(this).find('.prescription-loading').hide();
        $(this).find('.prescription-content').show();
        // Hide print button
        $(this).find('.print-prescription').hide();
    });
    

    
    // Print prescription button click
    $(document).on('click', '.print-prescription', function(e) {
        e.preventDefault();
        
        var modal = $('#view_prescription_modal');
        var prescriptionContent = modal.find('.prescription-details').html();
        
        if (!prescriptionContent) {
            showNotification('No prescription content to print', 'error');
            return;
        }
        
        // Create print window
        var printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Prescription</title>
                                 <style>
                     body { 
                         font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                         margin: 0; 
                         padding: 25px; 
                         background: #ffffff; 
                         color: #333;
                         line-height: 1.5;
                     }
                     
                     .prescription-view-details { 
                         background: #ffffff; 
                         border-radius: 0; 
                         padding: 35px; 
                         box-shadow: none;
                         max-width: 850px;
                         margin: 0 auto;
                     }
                     
                     /* Header Styles - Exact match to image */
                     .prescription-header { 
                         display: flex; 
                         align-items: center; 
                         justify-content: space-between; 
                         margin-bottom: 45px; 
                         padding-bottom: 25px;
                         border-bottom: 1px solid #0e82fd;
                     }
                     
                     .prescription-header h4 { 
                         color: #0e82fd; 
                         margin: 0; 
                         font-size: 22px; 
                         font-weight: 700;
                         text-transform: uppercase;
                         letter-spacing: 0.8px;
                     }
                     
                     .navbar-brand.logo { 
                         display: inline-block; 
                     }
                     
                     .navbar-brand.logo img { 
                         max-height: 55px; 
                         width: auto; 
                         filter: brightness(0) saturate(100%) invert(27%) sepia(51%) saturate(2878%) hue-rotate(346deg) brightness(104%) contrast(97%);
                     }
                     
                     /* Section Styles - Clean blue headers */
                     .section-title { 
                         color: #0e82fd; 
                         font-size: 19px; 
                         font-weight: 700; 
                         margin: 35px 0 25px 0; 
                         padding-bottom: 12px; 
                         border-bottom: 2px solid #0e82fd;
                         text-transform: uppercase;
                         letter-spacing: 0.6px;
                     }
                     
                     /* Info Group Styles - Two column layout like image */
                     .info-group { 
                         margin-bottom: 18px; 
                         padding: 12px 0; 
                         border-bottom: 1px solid #f0f0f0; 
                     }
                     
                     .info-group:last-child { 
                         border-bottom: none; 
                     }
                     
                     .info-group label { 
                         display: inline-block; 
                         margin: 0; 
                         color: #555; 
                         font-weight: 600; 
                         font-size: 15px;
                      }
                     
                     .info-group p { 
                         margin: 0; 
                         color: #333; 
                         font-size: 15px; 
                         font-weight: 400;
                      }
                     
                     /* Table Styles - Clean medical table like image */
                     .medicine-table { 
                         width: 100%; 
                         border-collapse: collapse; 
                         margin-top: 20px; 
                         font-size: 14px;
                         border: 1px solid #ddd;
                         border-radius: 0;
                         overflow: hidden;
                     }
                     
                     .medicine-table th { 
                         background: #0e82fd; 
                         color: #fff; 
                         font-weight: 700; 
                         text-align: center; 
                         padding: 15px 12px; 
                         border: 1px solid #0e82fd;
                         text-transform: uppercase;
                         font-size: 13px;
                         letter-spacing: 0.6px;
                     }
                     
                     .medicine-table td { 
                         padding: 12px 10px; 
                         border: 1px solid #ddd; 
                         vertical-align: middle; 
                         text-align: center;
                         font-weight: 400;
                         font-size: 13px;
                     }
                     
                     .medicine-table tbody tr:nth-child(even) { 
                         background-color: #f8f9fa; 
                     }
                     
                     .medicine-table tbody tr:nth-child(odd) { 
                         background-color: #ffffff; 
                     }
                     
                     /* Bootstrap Grid Classes */
                     .row { 
                         display: flex; 
                         flex-wrap: wrap; 
                         margin-right: -15px; 
                         margin-left: -15px; 
                     }
                     
                     .col-md-6 { 
                         flex: 0 0 45%; 
                         max-width: 50%; 
                         padding-right: 15px; 
                         padding-left: 15px; 
                     }
                     
                     .col-md-12 { 
                         flex: 0 0 100%; 
                         max-width: 100%; 
                         padding-right: 15px; 
                         padding-left: 15px; 
                     }
                     
                     /* Utility Classes */
                     .text-center { text-align: center; }
                     .d-flex { display: flex; }
                     .align-items-center { align-items: center; }
                     .justify-content-between { justify-content: space-between; }
                     .mb-0 { margin-bottom: 0; }
                     .mb-3 { margin-bottom: 1rem; }
                     .p-0 { padding: 0; }
                     .img-fluid { max-width: 100%; height: auto; }
                     
                     /* Enhanced Print Styles */
                     @media print { 
                         body { 
                             margin: 0; 
                             padding: 15px;
                             background: white;
                             font-size: 13px;
                         } 
                         
                         .prescription-view-details { 
                             background: white; 
                             box-shadow: none;
                             border: none;
                             padding: 20px;
                             margin: 0;
                         }
                         
                         .navbar-brand.logo img { 
                             max-height: 45px; 
                             filter: none;
                         }
                         
                         .prescription-header { 
                             margin-bottom: 25px; 
                             border-bottom: 1px solid #0e82fd;
                             padding-bottom: 15px;
                         }
                         
                         .prescription-header h4 {
                             font-size: 18px;
                         }
                         
                         .section-title {
                             margin: 25px 0 15px 0;
                             border-bottom: 2px solid #0e82fd;
                             font-size: 16px;
                         }
                         
                         .info-group {
                             margin-bottom: 12px;
                             padding: 8px 0;
                             font-size: 12px;
                         }
                         
                         .info-group label {
                             font-size: 12px;
                             min-width: 100%;
                             width: 100%;
                             display: block;
                         }
                         
                         .info-group p {
                             font-size: 12px;
                             width: 100%;
                             display: block;
                         }
                         
                         .medicine-table {
                             box-shadow: none;
                             border: 1px solid #ddd;
                             font-size: 11px;
                         }
                         
                         .medicine-table th {
                             background: #0e82fd !important;
                             -webkit-print-color-adjust: exact;
                             color-adjust: exact;
                             font-size: 11px;
                             padding: 8px 6px;
                         }
                         
                         .medicine-table td {
                             font-size: 11px;
                             padding: 6px 5px;
                         }
                         
                         .medicine-table tbody tr:nth-child(even) {
                             background-color: #f8f9fa !important;
                             -webkit-print-color-adjust: exact;
                             color-adjust: exact;
                         }
                         
                         /* RTL Support for Print */
                         @media print and (direction: rtl) {
                             body {
                                 direction: rtl;
                                 text-align: right;
                             }
                             
                             .prescription-header {
                                 flex-direction: row-reverse;
                             }
                             
                             .prescription-header h4 {
                                 text-align: right;
                             }
                             
                             .navbar-brand.logo {
                                 text-align: left;
                             }
                             
                             .section-title {
                                 text-align: right;
                             }
                             
                             .info-group {
                                 flex-direction: row-reverse;
                             }
                             
                             .info-group label {
                                 text-align: right;
                                 margin-left: 15px;
                                 margin-right: 0;
                             }
                             
                             .info-group p {
                                 text-align: left;
                             }
                             
                             .row {
                                 flex-direction: row-reverse;
                             }
                             
                             .col-md-6 {
                                 padding-right: 15px;
                                 padding-left: 15px;
                             }
                             
                             .medicine-table th,
                             .medicine-table td {
                                 text-align: center;
                             }
                             
                             .medicine-table th:first-child,
                             .medicine-table td:first-child {
                                 text-align: right;
                             }
                             
                             .medicine-table th:last-child,
                             .medicine-table td:last-child {
                                 text-align: left;
                             }
                         }
                         
                         /* RTL Support for Screen */
                         [dir="rtl"] body {
                             direction: rtl;
                             text-align: right;
                         }
                         
                         [dir="rtl"] .prescription-header {
                             flex-direction: row-reverse;
                         }
                         
                         [dir="rtl"] .prescription-header h4 {
                             text-align: right;
                         }
                         
                         [dir="rtl"] .navbar-brand.logo {
                             text-align: left;
                         }
                         
                         [dir="rtl"] .section-title {
                             text-align: right;
                         }
                         
                         [dir="rtl"] .info-group {
                             flex-direction: row-reverse;
                         }
                         
                         [dir="rtl"] .info-group label {
                             text-align: right;
                             margin-left: 15px;
                             margin-right: 0;
                         }
                         
                         [dir="rtl"] .info-group p {
                             text-align: left;
                         }
                         
                         [dir="rtl"] .row {
                             flex-direction: row-reverse;
                         }
                         
                         [dir="rtl"] .col-md-6 {
                             padding-right: 15px;
                             padding-left: 15px;
                         }
                         
                         [dir="rtl"] .medicine-table th,
                         [dir="rtl"] .medicine-table td {
                             text-align: center;
                         }
                         
                         [dir="rtl"] .medicine-table th:first-child,
                         [dir="rtl"] .medicine-table td:first-child {
                             text-align: right;
                         }
                         
                         [dir="rtl"] .medicine-table th:last-child,
                         [dir="rtl"] .medicine-table td:last-child {
                             text-align: left;
                         }
                     }
                 </style>
            </head>
            <body>
                ${prescriptionContent}
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    });
    
    // Modal show event - add some debugging
    $('#view_prescription_modal').on('shown.bs.modal', function() {
        console.log('View prescription modal opened');
    });
    
    // Helper function to show notifications (if needed)
    function showNotification(message, type) {
        if (typeof jQuery.sticky !== 'undefined') {
            // Use existing sticky notification system
            jQuery.sticky(message, {
                classList: type === 'success' ? 'success' : 'important',
                speed: 200,
                autoclose: 5000
            });
        } else {
            // Fallback to alert
            alert(message);
        }
    }
});
