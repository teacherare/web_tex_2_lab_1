<?php
    session_start();
    $t=0;
    include_once("ktl.php");
    if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['a']) && !empty($_POST['b']) && !empty($_POST['c']) && !empty($_POST['d']) && !empty($_POST['e']) && !empty($_POST['f']) && !empty($_POST['g'])){
        $a = filter_input(INPUT_POST, "a", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $a = krillToLotin($a);
        $b = filter_input(INPUT_POST, "b", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $b = krillToLotin($b);
        $d = htmlspecialchars($_POST['d'], ENT_QUOTES);
        if (!preg_match('/^[0-9]{4}\-[0-9]{2}\-[0-9]{2}$/', $d)) {
            echo "Tug`ilgan sanasi darchasiga xato ma`lumot kiritilgan";
            include_once ("index.php");
        }
        else {
            $c = filter_input(INPUT_POST, "c", FILTER_SANITIZE_FULL_SPECIAL_CHARS);  
            if (!($c == 'erkak' or $c == 'ayol')) {
                echo "Jins darchasiga xato ma'lumot kiritilgan";
                include_once ("index.php");
            }
            else { 
                $e = filter_input(INPUT_POST, "e", FILTER_SANITIZE_EMAIL);
                if (!(filter_var($e, FILTER_VALIDATE_EMAIL))){
                    echo "Email darchasiga xato ma'lumot kiritilgan";
                    include_once ("index.php");
                }
                else {            
                    $f = filter_input(INPUT_POST, "f", FILTER_SANITIZE_URL);
                    if (!(filter_var($f, FILTER_VALIDATE_URL))){
                        echo "Shaxsiy web sahifasi darchasiga xato ma'lumot kiritilgan";
                        include_once ("index.php");
                    }
                    else { 
                        $g = filter_input(INPUT_POST, "g", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                        $t= 1;
                    }
                }               
            }
        }   
    }
    else {
        echo "Formadagi majburiy darchalar to'ldirilmagan";
        include_once "index.php";
    }
// faylni yuklash qismi
    if ($t ==1) {
        if($_FILES['h']['error']) {
            echo "fayl yuklanmadi. Xatolik kodi:". $_FILES['h']['error'];
        }
        else {
            // faylning vaqtincha saqlangan manzilini olish
            $tmp = $_FILES['h']['tmp_name'];
            // MIME turini aniqlash uchun finfo obyektidan foydalanish
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            // qabul qilinayotgan fayl MIME turini aniqlash 
            $mimeType = $finfo->file($tmp);
            // yuklash ruxsat etilgan MIME turlari
            $allowedTypes = [ 'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 
            'image/webp', 'image/bmp', 'image/x-ms-bmp',  'image/tiff', 'image/x-tiff',
            'image/svg+xml', 'image/vnd.adobe.photoshop', 'image/heic', 'image/heif', 'image/avif' ];
            if (!in_array($mimeType, $allowedTypes)) {
                echo "Ruxsat etilmagan turdagi fayl yuklangan";
                include_once ("index.php");
            } 
            else {
                if ($_FILES['h']['size'] > 20*1024*1024) {
                    echo "Fayl hajmi 20 Mbaytdan katta";
                    include_once ("index.php"); 
                }
                else {
                    // Fayl nomini olish
                    $name = $_FILES['h']['name'];
                    // Fayl kengaytmasini olish
                    $kengaytma = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    // Tug'ilgan sana formatini ddmmyyyy shakliga o'zgartirish
                    $sana = str_replace('-', '', $d); // yyyy-mm-dd -> yyyymmdd
                    // Faylni yuklash vaqtini olish
                    $yVaqti = date('YmdHis'); // YilOynKunSoatDaqiqaSoniya
                    // Yangi fayl nomini yaratish
                    $newName = $sana . '_' . $yVaqti . '.' . $kengaytma;             
                    //faylni yuklash uchun yo'lni aniqlash
                    $yul = "upload/".$newName;
                    // faylni serverdagi vaqtincha saqlangan joydan ko'rsatilga yo'lga ko'chirish
                    $upload = move_uploaded_file($tmp, $yul);
          echo "fayl yuklandi";
          $t=2;
        }    
      }
    }
  }
  // Ma'lumotlarni saqlab qolish
  if ($t ==2 ) {
    $_SESSION['fam'] = $a;
    $_SESSION['ism'] = $b;
    $_SESSION['tsana'] = $d;
    $_SESSION['fayl'] = $yul;
    setcookie('email', $e, time()+ 60*60);
    header("Location: ikki.php");
    exit;
  }



?>