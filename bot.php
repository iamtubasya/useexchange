<?php
error_reporting(0);

include("@iamtubasya");

$hitam="\033[0;30m"; $abu2="\033[1;30m";               $putih="\033[0;37m"; $putih2="\033[1;37m";$merah="\033[0;31m"; $merah2="\033[1;31m";             $hijau="\033[0;32m"; $hijau2="\033[1;32m";$kuning="\033[0;33m"; $kuning2="\033[1;33m";           $biru="\033[0;34m"; $biru2="\033[1;34m";$ungu="\033[0;35m"; $purple2="\033[1;35m";             $lblue="\033[0;36m"; $lblue2="\033[1;36m";                                                       $putih1="\033[7;37m";$merah1="\033[7;31m";                                  $hijau1="\033[7;32m";$kuning1="\033[7;33m";$biru1="\033[7;34m";                                   $ungu1="\033[7;35m";$lblue1="\033[7;36m";

// BANNER 1

function banner(){

date_default_timezone_set('Asia/Jakarta');


$hitam="\033[0;30m"; $abu2="\033[1;30m";               $putih="\033[0;37m"; $putih2="\033[1;37m";$merah="\033[0;31m"; $merah2="\033[1;31m";             $hijau="\033[0;32m"; $hijau2="\033[1;32m";$kuning="\033[0;33m"; $kuning2="\033[1;33m";           $biru="\033[0;34m"; $biru2="\033[1;34m";$ungu="\033[0;35m"; $ungu2="\033[1;35m";             $lblue="\033[0;36m"; $lblue2="\033[1;36m";                                                       $putih1="\033[7;37m";$merah1="\033[7;31m";                                  $hijau1="\033[7;32m";$kuning1="\033[7;33m";$biru1="\033[7;34m";                                   $ungu1="\033[7;35m";$lblue1="\033[7;36m";
$date = "    Asia/Jakarta : ".date("H:i")." WIB  ||  ".date("D, d-M-Y");

$banner =
$hijau2."\n\n".$date."\n".$putih2.
$putih1."~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~".$hitam."\n\n".

$merah2."   ██████╗  ██╗  ██╗  ██╗  ██████╗   ███████╗  ██████╗ ".$hitam."\n".
$merah2."  ██╔════╝  ██║  ██║  ██║  ██╔══██╗  ██╔════╝  ██╔══██╗".$hitam."\n".
$merah2."  ██║       ███████║  ██║  ██████╔╝  █████╗    ██████╔╝".$hitam."\n".
$putih2."  ██║       ██╔══██║  ██║  ██╔═══╝   ██╔══╝    ██╔══██╗".$hitam."\n".
$putih2."  ╚██████╗  ██║  ██║  ██║  ██║       ███████╗  ██║  ██║".$hitam."\n".
$putih2."   ╚═════╝  ╚═╝  ╚═╝  ╚═╝  ╚═╝       ╚══════╝  ╚═╝  ╚═╝".$hitam."\n\n".
$merah2."  █████╗██╗   ██╗  ██╗██╗  ██╗".$hitam.$putih2." • AUTHOR  : ".$kuning2."I'M TUBASYA".$hitam."\n".
$merah2."  ██╔══╝██║   ██║  ██║╚██╗██╔╝".$hitam."\n".
$merah2."  ████╗ ██║   ██║  ██║ ╚███╔╝ ".$hitam.$putih2." • TWITTER : ".$lblue2."@ChiperFlux".$hitam."\n".
$putih2."  ██╔═╝ ██║   ██║  ██║ ██╔██╗ ".$hitam."\n".
$putih2."  ██║   █████╗╚█████╔╝██╔╝ ██╗".$hitam.$putih2." • TELE ID : ".$biru2."@Chiper_Flux".$hitam."\n".
$putih2."  ╚═╝   ╚════╝ ╚════╝ ╚═╝  ╚═╝".$hitam."\n".$putih2.
$putih1."~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~".$hitam."\n".
$putih2."\n  ".$lblue1." USE EXCHANGE ".$hitam.$putih2."  • Auto Referral only \n".
$putih2."                  • WEBSITE : ".$kuning2."https://useexchange.com\n".
$putih1."~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~".$hitam."\n";
return $banner;

}




function menu(){
include('data.php');
$cekmail=strlen($email);
if ($cekmail > 3) {

}else{
$email="Email kosong";
}
$cekreff=strlen($reff);
if ($reff > 3) {
}else{
$reff="Kode referral kosong";
}


$mailname=explode("@",$email);
$mailname=$mailname[0];

$hitam="\033[0;30m"; $abu2="\033[1;30m";               $putih="\033[0;37m"; $putih2="\033[1;37m";$merah="\033[0;31m"; $merah2="\033[1;31m";             $hijau="\033[0;32m"; $hijau2="\033[1;32m";$kuning="\033[0;33m"; $kuning2="\033[1;33m";           $biru="\033[0;34m"; $biru2="\033[1;34m";$ungu="\033[0;35m"; $purple2="\033[1;35m";             $lblue="\033[0;36m"; $lblue2="\033[1;36m";                                                       $putih1="\033[7;37m";$merah1="\033[7;31m";                                  $hijau1="\033[7;32m";$kuning1="\033[7;33m";$biru1="\033[7;34m";                                   $ungu1="\033[7;35m";$lblue1="\033[7;36m";
system("clear");
echo banner()."\n";;
    echo $putih2.$lblue1." • Dasboard • $hitam   ".$putih2.$kuning1." $mailname | $reff $hitam \n\n";

    echo $putih2.$putih1." 1 ".$hitam." ".$putih2.$hijau1." Start Session ".$hitam."\n\n";
    echo $putih2.$putih1." 2 ".$hitam." ".$putih2.$hijau1." Input data ".$hitam."\n\n";
    echo $putih2.$putih1." 0 ".$hitam." ".$putih2.$merah1." Exit ".$hitam;
    echo $putih2."\n\n Pilih : ";
}


function dashboard(){

$hitam="\033[0;30m"; $abu2="\033[1;30m";               $putih="\033[0;37m"; $putih2="\033[1;37m";$merah="\033[0;31m"; $merah2="\033[1;31m";             $hijau="\033[0;32m"; $hijau2="\033[1;32m";$kuning="\033[0;33m"; $kuning2="\033[1;33m";           $biru="\033[0;34m"; $biru2="\033[1;34m";$ungu="\033[0;35m"; $purple2="\033[1;35m";             $lblue="\033[0;36m"; $lblue2="\033[1;36m";                                                       $putih1="\033[7;37m";$merah1="\033[7;31m";                                  $hijau1="\033[7;32m";$kuning1="\033[7;33m";$biru1="\033[7;34m";                                   $ungu1="\033[7;35m";$lblue1="\033[7;36m";

menu();
$pilih=trim(fgets(STDIN));

if($pilih==0){
exit;
}
if($pilih==1){
gasbot();
}
if($pilih==2){
inputdata();
}
else{

dashboard();

}

}



function gasbot(){

$hitam="\033[0;30m"; $abu2="\033[1;30m";               $putih="\033[0;37m"; $putih2="\033[1;37m";$merah="\033[0;31m"; $merah2="\033[1;31m";             $hijau="\033[0;32m"; $hijau2="\033[1;32m";$kuning="\033[0;33m"; $kuning2="\033[1;33m";           $biru="\033[0;34m"; $biru2="\033[1;34m";$ungu="\033[0;35m"; $purple2="\033[1;35m";             $lblue="\033[0;36m"; $lblue2="\033[1;36m";                                                       $putih1="\033[7;37m";$merah1="\033[7;31m";                                  $hijau1="\033[7;32m";$kuning1="\033[7;33m";$biru1="\033[7;34m";                                   $ungu1="\033[7;35m";$lblue1="\033[7;36m";
include("data.php");



$cekmail=explode("@",$email);

    if ($cekmail[1]=="gmail.com") {
$cekreff=strlen($reff);
        if ($reff > 3) {

system("clear"); echo banner();

$s=1;
echo "\n";
while(true){

echo $kuning2."\r START SESSION $s%"; usleep(25000);
$s++;

if($s==101){
sleep(1);
break;
}

}

echo $hitam;

$update=file_get_contents('https://raw.githubusercontent.com/iamtubasya/useexchange/main/%40iamtubasya');
file_put_contents("@iamtubasya",$update);
system('am start -a android.intent.action.VIEW -d "twitter://user?screen_name=chiperflux"'); sleep(5);


            startbot();

        } else {
            dashboard();
        }

    } else {

        dashboard();
    }
}


function inputdata(){

$hitam="\033[0;30m"; $abu2="\033[1;30m";               $putih="\033[0;37m"; $putih2="\033[1;37m";$merah="\033[0;31m"; $merah2="\033[1;31m";             $hijau="\033[0;32m"; $hijau2="\033[1;32m";$kuning="\033[0;33m"; $kuning2="\033[1;33m";           $biru="\033[0;34m"; $biru2="\033[1;34m";$ungu="\033[0;35m"; $purple2="\033[1;35m";             $lblue="\033[0;36m"; $lblue2="\033[1;36m";                                                       $putih1="\033[7;37m";$merah1="\033[7;31m";                                  $hijau1="\033[7;32m";$kuning1="\033[7;33m";$biru1="\033[7;34m";                                   $ungu1="\033[7;35m";$lblue1="\033[7;36m";
system("clear"); echo banner();
echo "\n";

echo $putih2."  $lblue1 • INPUT EMAIL • $hitam\n\n";
echo $putih2."  ".$putih1." 0 ".$hitam." ".$putih2.$merah1." CANCEL ".$hitam;

echo $putih2."\n\n   • Email :$hijau2 ";

$email=trim(fgets(STDIN));


if($email==false){
dashboard();
}

sleep(1);

system("clear"); echo banner();
echo "\n";

echo $putih2."  $lblue1 • INPUT PASSWORD • $hitam\n\n";
echo $putih2."  ".$putih1." 0 ".$hitam." ".$putih2.$merah1." CANCEL ".$hitam;

echo $kuning2."\n\n # NOTE -> Bukan password login, Tapi password AppGmail";
echo $putih2."\n   • Password :$hijau2 ";
$pwapp=trim(fgets(STDIN));
if($pwapp==false){
dashboard();
}
sleep(1);

system("clear"); echo banner();
echo "\n";

echo $putih2."  $lblue1 • INPUT KODE REFERRAL • $hitam\n\n";
echo $putih2."  ".$putih1." 0 ".$hitam." ".$putih2.$merah1." CANCEL ".$hitam;

echo $putih2."\n\n   • Kode Referral :$kuning2 ";
$reff=trim(fgets(STDIN));

if($reff==false){
dashboard();
}


sleep(1);


system("clear"); echo banner();

$s=1;
echo "\n";
while(true){

if($s==101){break;}

echo $putih2."\r • SETUP YOUR ACCOUNT $s%"; usleep(25000);
$s++;

}

$imap=file_get_contents("imaprep.js");
$imap=str_replace("ALAMAT_EMAIL",$email,$imap);
$imap=str_replace("PASSWORD_APP",$pwapp,$imap);

file_put_contents("imap.js",$imap);

$kref=file_get_contents('datain.php');
$kref=str_replace("ALAMAT_EMAIL",$email,$kref);
$kref=str_replace("KODE_REFF",$reff,$kref);

file_put_contents("data.php",$kref);

echo $putih2." ->$hijau2 Success"; sleep(2);
dashboard();
}
