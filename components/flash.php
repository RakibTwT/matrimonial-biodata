<?php
// flash.php - show session flash messages
if (isset($_SESSION['flash'])):
    foreach ($_SESSION['flash'] as $type => $message):
        $alertType = ($type === 'success') ? 'alert-success' : 'alert-danger';
        echo "<div class='container mt-3'>
                <div class='alert {$alertType} alert-dismissible fade show' role='alert'>
                    {$message}
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>
              </div>";
    endforeach;
    unset($_SESSION['flash']);
endif;
