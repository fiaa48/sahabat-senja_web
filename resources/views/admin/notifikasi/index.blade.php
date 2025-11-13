<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

    <style>
        .notification {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }
        .notification .icon {
            font-size: 40px;
            color: #8B7355;
        }
        .notification .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            border-radius: 50%;
            padding: 3px 7px;
            font-size: 14px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="notification" id="notifBtn">
        <i class="fa fa-bell icon"></i>
        @if($count > 0)
            <span class="badge" id="notifCount">{{ $count }}</span>
        @endif
    </div>

    <script>
        $('#notifBtn').on('click', function() {
            $.ajax({
                url: "{{ route('notifikasi.read') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        $('#notifCount').fadeOut(); // hilangkan badge
                    }
                }
            });
        });
    </script>
</body>
</html>
