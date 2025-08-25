<?php
declare(strict_types=1);

function flash(string $key, ?string $val=null): ?string {
    if ($val !== null) { $_SESSION['flash'][$key] = $val; return null; }
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function render_flash(): void {
    foreach (['success'=>'success','error'=>'danger','info'=>'info'] as $k=>$cls) {
        if ($m = flash($k)) {
            echo '<div class="alert alert-'.$cls.'">'.$m.'</div>';
        }
    }
}
