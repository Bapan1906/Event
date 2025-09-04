<div class="modal fade" id="notificationsModal" tabindex="-1" role="dialog" aria-labelledby="notificationsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notificationsModalLabel">Notifications</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @foreach($notifications as $notification)
                    <a href="{{ $notification->link }}" class="notification-link" data-notification-id="{{ $notification->id }}">
                        {{ optional($notification->agent)->name ?? 'Unknown Agent' }} added a new land purchase.
                    </a>
                    <hr>
                @endforeach
            </div>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>

                $(document).ready(function () {
                    // alert("hi");
                    // // console.log({{ env('APP_URL') }});
                    // alert("hello");
                    
                    $('.notification-link').click(function (e) {
                        e.preventDefault();
                        var notificationId = $(this).data('notification-id');
                        var link = $(this).attr('href');
                        
                        $.get('notifications/mark-as-read/' + notificationId, function (data) {        
                            window.location.href = link;
                        });
                    });
                });
                function pageRedirect(link) {
        window.location.replace(link);
    }      
    
            </script>
            
        </div>
    </div>
</div>
