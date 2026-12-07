"use strict";

// notification alert JS
const NOTIF = $('#notification-alert');

function notification_alert(status, text) {
    var notes = 'Terdapat isian wajib yang masih kosong';
    var color = 'danger';

    if (status == 'success') {
        notes = 'Berhasil';
        color = 'success';
    } else if (status == 'error') {
        notes = 'Terdapat Error';
    } else if (status == 'warning') {
        notes = 'Data Kosong';
        color = 'warning';
    }

    var html = '<div class="alert alert-dismissible bg-light-'+color+' d-flex flex-column flex-sm-row p-5 mb-10">'+
    '<i class="ki-duotone ki-notification-bing fs-2hx text-'+color+' me-4 mb-5 mb-sm-0"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>'+
    '<div class="d-flex flex-column pe-0 pe-sm-10">'+
    '<h4 class="fw-semibold">'+notes+'</h4>'+
    '<span>'+text+'</span>'+
    '</div>'+
    '<button type="button" class="position-absolute position-sm-relative m-2 m-sm-0 top-0 end-0 btn btn-icon ms-sm-auto" data-bs-dismiss="alert">'+
    '<i class="ki-duotone ki-cross fs-1 text-'+color+'"><span class="path1"></span><span class="path2"></span></i>'+
    '</button>'+
    '</div>';

    NOTIF.append(html);
}

function bsTooltip() {
    $('[data-bs-toggle="tooltip"]').tooltip()
}

function rmTooltip() {
    $('[data-bs-toggle="tooltip"]').blur()
    $('.tooltip').remove();
}

function numberWithCommas(x) {
    if(x == null) {
        return 0;
    } else {
        return x.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ".");
    }
}

function cekForm(el) {
    var isValid = true;
    el.find('select').each(function() {
        if($(this).prop('required')) {
            if ($(this).val() === '' || $(this).val() === null ) {
                if($(this).prop('class').includes('select2-hidden-accessible')) {
                    $(this).parent().find('.select2-selection').addClass('is-invalid')
                }
                isValid = false;
                $(this).addClass('is-invalid')
                // notification_alert('warning',$(this).attr('data-placeholder'))
            }
        }
    });
    el.find('input').each(function() {
        if($(this).prop('required')) {

            if ( $(this).val() === '' ) {
                isValid = false;
                $(this).addClass('is-invalid')
                // notification_alert('warning',$(this).attr('placeholder'))
            }
        }
    });
    el.find('input').each(function() {
        if($(this).prop('class').includes('is-invalid')) {

            if ( $(this).val() !== '' ) {
                $(this).removeClass('is-invalid')
                // $(this).addClass('is-valid')
                // notification_alert('warning',$(this).attr('placeholder'))
            }
        }
    });

    if(isValid) {
        $('#loader-form-submit-simpan').removeClass('d-none')
    }

    return isValid;
}
