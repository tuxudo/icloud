<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/icloud/icloud" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<div id="report_btn" style="font-size: large; float: right;">
    <a href="/show/report/icloud/icloud_report" title="Report">
        <i class="btn btn-default tab-btn fa fa-bar-chart-o"></i>
    </a>
</div>
<h2><i class="fa fa-cloud"></i> <span data-i18n="icloud.icloud"></span></h2>
<div id="icloud-tab"></div>
<div id="icloud-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>


<script>
$(document).on('appReady', function(){
    var esc = function(s) {
        return $('<div>').text(s == null ? '' : String(s)).html();
    };

    $.getJSON(appUrl + '/module/icloud/get_tab_data/' + serialNumber)
    .done(function(data){
        // Set count of iCloud logins
        $('#icloud-cnt').text(data.length);
        var skipThese = ['id','serial_number'];

        // Check if we have iCloud data
        if (!data || data.length == 0){
            $('#icloud-msg').text(i18n.t('no_data'));
            return;
        }

        // Hide loading message
        $('#icloud-msg').text('');
        $('#icloud-tab').empty();

        $.each(data, function(i,d){

            // Generate rows from data
            var rows = ''
            for (var prop in d){
                // Skip skipThese
                if(skipThese.indexOf(prop) == -1){
                    // Do nothing for empty values to blank them
                    if ((d[prop] == '' || d[prop] == null || d[prop] == "none" || prop == '') && d[prop] !== 0){
                        rows = rows

                    // Format enabled/disabled
                    } else if(prop.indexOf('_enabled') > -1 && d[prop] == 0){
                        rows = rows + '<tr><th>'+i18n.t('icloud.'+prop)+'</th><td>'+i18n.t('disabled')+'</td></tr>';
                    } else if(prop.indexOf('_enabled') > -1 && d[prop] == 1){
                        rows = rows + '<tr><th>'+i18n.t('icloud.'+prop)+'</th><td>'+i18n.t('enabled')+'</td></tr>';

                    // Format yes/no
                    } else if((prop == "beta" || prop == "cloud_photo_only_keep_thumbnail" || prop == "clouddesktop_declined_upgrade" || prop == "clouddesktop_first_sync_down_complete" || prop == "family_show_manage_family" || prop == "is_managed_apple_id" || prop == "logged_in" || prop == "notes_dot_mac_mail_supported" || prop == "mail_and_notes_dot_mac_mail_supported" || prop == "primary_email_verified"  || prop == "should_configure" || prop == "imessage_currently_syncing" || prop.indexOf('_beta') > -1) && d[prop] == 0){
                        rows = rows + '<tr><th>'+i18n.t('icloud.'+prop)+'</th><td>'+i18n.t('no')+'</td></tr>';
                    } else if((prop == "beta" || prop == "cloud_photo_only_keep_thumbnail" || prop == "clouddesktop_declined_upgrade" || prop == "clouddesktop_first_sync_down_complete" || prop == "family_show_manage_family" || prop == "is_managed_apple_id" || prop == "logged_in" || prop == "notes_dot_mac_mail_supported" || prop == "mail_and_notes_dot_mac_mail_supported" || prop == "primary_email_verified" || prop == "should_configure" || prop == "imessage_currently_syncing" || prop.indexOf('_beta') > -1) && d[prop] == 1){
                        rows = rows + '<tr><th>'+i18n.t('icloud.'+prop)+'</th><td>'+i18n.t('yes')+'</td></tr>';

                    // Else, build out rows from devices
                    } else {
                        rows = rows + '<tr><th>'+i18n.t('icloud.'+prop)+'</th><td>'+esc(d[prop])+'</td></tr>';
                    }
                }
            }

            $('#icloud-tab')
                .append($('<h4>')
                    .append($('<i>')
                        .addClass('fa fa-cloud'))
                    .append(document.createTextNode(' ' + (d.account_id || ''))))
                .append($('<div style="max-width:600px;">')
                    .append($('<table>')
                        .addClass('table table-striped table-condensed')
                        .append($('<tbody>')
                            .append(rows))))
        })
    })
    .fail(function(){
        $('#icloud-msg').text(i18n.t('error') || 'Error loading data');
    });
});
</script>
