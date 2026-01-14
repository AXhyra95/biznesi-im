<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class PrivilegjetSeeder extends Seeder
{
    public function run(){

        DB::table('permissions')->insert([
            // Futje magazine / heqje magazine.
            ['id'=>'1','name' =>'futjemagazine','desc' =>'Shton sasi ne magazine','category'=>'Magazina','guard_name'=>'web','is_public'=>true,'is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'2','name' =>'heqjemagazine','desc' =>'Heq sasi nga magazina','category'=>'Magazina','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'103','name' =>'rishikimmagazine','desc' =>'Rishiko sasine ne magazine','category'=>'Magazina','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'104','name' =>'transferomagazinen','desc' =>'Transfero magazinen','category'=>'Magazina','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Rolet.
            ['id'=>'3','name' =>'krijorolet','desc' =>'Shton role','category'=>'Rolet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'4','name' =>'listorolet','desc' =>'Listn rolet','category'=>'Rolet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'5','name' =>'perditesorolet','desc' =>'Perditeson rolet','category'=>'Rolet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'6','name' =>'fshijrolet','desc' =>'Fshin rolet','category'=>'Rolet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'91','name' =>'perditesoprivilegjetrolit','desc' =>'Perditeson privilegjet e rolit','category'=>'Rolet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Privilegjet.
            ['id'=>'7','name' =>'shikoprivilegjet','desc' =>'Shikon privilegjet','category'=>'Privilegjet','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'8','name' =>'listoprivilegjet','desc' =>'Liston privilegjet','category'=>'Privilegjet','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'9','name' =>'perditesoprivilegjet','desc' =>'Perditeson privilegjet','category'=>'Privilegjet','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Shtetet.
            ['id'=>'10','name' =>'listoshtetet','desc' =>'Liston shtetet','category'=>'Shtetet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'11','name' =>'shtoshtet','desc' =>'Shton shtetet','category'=>'Shtetet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'12','name' =>'perditesoshtet','desc' =>'Perditeson shtetet','category'=>'Shtetet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'13','name' =>'fshijshtet','desc' =>'Fshin shtetet','category'=>'Shtetet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Tvsh.
            ['id'=>'106','name' =>'listotvsh','desc' =>'Liston tvsh-te','category'=>'Tvsh-ja','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'107','name' =>'shtotvsh','desc' =>'Shton tvsh-ne','category'=>'Tvsh-ja','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'108','name' =>'perditesotvsh','desc' =>'Perditeson tvsh-ne','category'=>'Tvsh-ja','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'109','name' =>'fshijtvsh','desc' =>'Fshin tvsh-ne','category'=>'Tvsh-ja','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],

            // Qytetet.
            ['id'=>'14','name' =>'listoqytetet','desc' =>'Liston qytetet','category'=>'Qytetet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'15','name' =>'shtoqytet','desc' =>'Shton qytetet','category'=>'Qytetet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'16','name' =>'perditesoqytet','desc' =>'Perditeson qytetet','category'=>'Qytetet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'17','name' =>'fshijqytet','desc' =>'Fshin qytetet','category'=>'Qytetet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Monedhat.
            ['id'=>'18','name' =>'listomonedhat','desc' =>'Liston monedhat','category'=>'Monedhat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'19','name' =>'shtomonedhe','desc' =>'Shton monedhat','category'=>'Monedhat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'20','name' =>'perditesomonedhe','desc' =>'Perditeson monedhat','category'=>'Monedhat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'21','name' =>'fshijmonedhe','desc' =>'Fshin monedhat','category'=>'Monedhat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Kategorite e shpenzimeve.
            ['id'=>'22','name' =>'listokatshpenzime','desc' =>'Liston kategorite e shpenzimeve','category'=>'Kategori shpenzimesh','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'23','name' =>'shtokatshpenzime','desc' =>'Shton kategorite e shpenzimeve','category'=>'Kategori shpenzimesh','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'24','name' =>'perditesokatshpenzime','desc' =>'Perditeson kategorite e shpenzimeve','category'=>'Kategori shpenzimesh','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'25','name' =>'fshijatshpenzime','desc' =>'Fshin kategorite e shpenzimeve','category'=>'Kategori shpenzimesh','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Metoda pageses.
            ['id'=>'26','name' =>'listomenyrepagese','desc' =>'Liston menyrat e pageses','category'=>'Metoda pageses','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'27','name' =>'shtomenyrepagese','desc' =>'Liston menyrat e pageses','category'=>'Metoda pageses','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'28','name' =>'perditesomenyrepagese','desc' =>'Liston menyrat e pageses','category'=>'Metoda pageses','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'29','name' =>'fshijmenyrepagese','desc' =>'Liston menyrat e pageses','category'=>'Metoda pageses','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Kategori Atikulli.
            ['id'=>'30','name' =>'listokategoriartikulli','desc' =>'Liston kategorite e artikullit','category'=>'Kategori Atikulli','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'31','name' =>'shtokategoriartikulli','desc' =>'Shton kategorite e artikullit','category'=>'Kategori Atikulli','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'32','name' =>'perditesokategoriartikulli','desc' =>'Perditeson kategorite e artikullit','category'=>'Kategori Atikulli','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'33','name' =>'fshijkategoriartikulli','desc' =>'Fshin kategorite e artikullit','category'=>'Kategori Atikulli','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Njesi matese atikulli.
            ['id'=>'34','name' =>'listonjesimateseartikulli','desc' =>'Liston njesite matese','category'=>'Njesite matese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'35','name' =>'shtonjesimateseartikulli','desc' =>'Shton njesite matese','category'=>'Njesite matese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'36','name' =>'perditesonjesimateseartikulli','desc' =>'Perditeson njesite matese','category'=>'Njesite matese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'37','name' =>'fshijnjesimateseartikulli','desc' =>'Fshin njesite matese','category'=>'Njesite matese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Konfigurimet.
            ['id'=>'38','name' =>'listokonfigurime','desc' =>'Liston konfigurimet','category'=>'Konfigurimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'39','name' =>'perditesokonfigurime','desc' =>'Perditeson konfigurimet','category'=>'Konfigurimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // LLogari Bankare.
            ['id'=>'40','name' =>'listollogaribankare','desc' =>'Liston llogarite bankare','category'=>'Llogarite bankare','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'41','name' =>'shtollogaribankare','desc' =>'Shton llogarite bankare','category'=>'Llogarite bankare','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'42','name' =>'perditesollogaribankare','desc' =>'Perditeson llogarite bankare','category'=>'Llogarite bankare','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'43','name' =>'fshijllogaribankare','desc' =>'Fshin llogarite bankare','category'=>'Llogarite bankare','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Magazina dyqanet.
            ['id'=>'99','name' =>'listodyqanet','desc' =>'Liston dyqanet','category'=>'Dyqanet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'100','name' =>'shtodyqanin','desc' =>'Shton dyqanin','category'=>'Dyqanet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'101','name' =>'perditesodyqanin','desc' =>'Perditeson dyqanin','category'=>'Dyqanet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'102','name' =>'fshijdyqanin','desc' =>'Fshin dyqanin','category'=>'Dyqanet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Magazina artikujt.
            ['id'=>'44','name' =>'listoartikujt','desc' =>'Liston artikujt','category'=>'Artikujt','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'45','name' =>'shtoartikull','desc' =>'Shton artikujt','category'=>'Artikujt','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'46','name' =>'perditesoartikull','desc' =>'Perditeson artikujt','category'=>'Artikujt','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'47','name' =>'fshijartikull','desc' =>'Fshin artikujt','category'=>'Artikujt','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'105','name' =>'fshijartikujnegrup','desc' =>'Fshin artikujt ne grup','category'=>'Artikujt','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Magazina recetat.
            ['id'=>'158','name' =>'listorecetat','desc' =>'Listo recetat','category'=>'Recetat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'159','name' =>'shtorecete','desc' =>'Shto recete','category'=>'Recetat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'160','name' =>'perditesorecete','desc' =>'Perditeso recete','category'=>'Recetat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'161','name' =>'fshijrecete','desc' =>'Fshij receten','category'=>'Recetat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Administratoret.
            ['id'=>'93','name' =>'shtoadmin','desc' =>'Shton administrator','category'=>'Administratoret','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'94','name' =>'listoadminet','desc' =>'Listn administratoret','category'=>'Administratoret','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'95','name' =>'perditesoadmin','desc' =>'Perditeson administratoret','category'=>'Administratoret','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'96','name' =>'fshijadmin','desc' =>'Fshin administratoret','category'=>'Administratoret','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'97','name' =>'modifikoprivilegjeadminit','desc' =>'Mondifikon privilegjet adminit','category'=>'Administratoret','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'98','name' =>'caktivizoadminin','desc' =>'Caktivizon adminin','category'=>'Administratoret','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'115','name' =>'aktivizoadminin','desc' =>'Aktivizon adminin','category'=>'Administratoret','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'116','name' =>'ndryshovlefshmerine','desc' =>'Ndrysho vlefshmerine','category'=>'Administratoret','guard_name'=>'web','is_public'=>false,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Punonjesit.
            ['id'=>'48','name' =>'listopunetoret','desc' =>'Liston punonjesit','category'=>'Punonjesit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'49','name' =>'shtopunetor','desc' =>'Shton punonjesit','category'=>'Punonjesit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'50','name' =>'perditesopuntoret','desc' =>'Perditeson punonjesit','category'=>'Punonjesit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'51','name' =>'fshijpunetor','desc' =>'Fshin punonjesit','category'=>'Punonjesit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'92','name' =>'shikoprofilinpunonjes','desc' =>'Shiko profilin e punonjesit','category'=>'Punonjesit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'117','name' =>'aktivizopunonjes','desc' =>'Aktivizo punonjesin','category'=>'Punonjesit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'118','name' =>'caktivizopunonjes','desc' =>'Caktivizo punonjesin','category'=>'Punonjesit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Furnitoret.
            ['id'=>'52','name' =>'listofurnitor','desc' =>'Liston furnitoret','category'=>'Furnitoret','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'53','name' =>'shtofurnitor','desc' =>'Shton furnitoret','category'=>'Furnitoret','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'54','name' =>'perditesofurnitor','desc' =>'Perditeson furnitoret','category'=>'Furnitoret','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'55','name' =>'fshijfurnitor','desc' =>'Fshin furnitoret','category'=>'Furnitoret','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'140','name' =>'fshijfurnitorenegrup','desc' =>'Fshin furnitoret ne grup','category'=>'Furnitoret','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Klientet.
            ['id'=>'56','name' =>'listoklientet','desc' =>'Liston klientet','category'=>'Klientet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'57','name' =>'shtoklient','desc' =>'Shton klientet','category'=>'Klientet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'58','name' =>'perditesoklient','desc' =>'Perditeso klientet','category'=>'Klientet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'59','name' =>'fshijklient','desc' =>'Fshin klientin','category'=>'Klientet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'139','name' =>'fshijklientenegrup','desc' =>'Fshin kliente ne grup','category'=>'Klientet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Faturat Hyrese.
            ['id'=>'60','name' =>'listofaturathyrese','desc' =>'Liston faturat furnizuese','category'=>'Faturat hyrese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'61','name' =>'shtofaturehyrese','desc' =>'Shton furnizim','category'=>'Faturat hyrese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'62','name' =>'shikofaturenhyrese','desc' =>'Shikon faturat furnizuese','category'=>'Faturat hyrese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'63','name' =>'fshijfaturenhyrese','desc' =>'Fshin faturat furnizuese','category'=>'Faturat hyrese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'64','name' =>'anullofaturehyrese','desc' =>'Anullon faturat furnizuese','category'=>'Faturat hyrese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'65','name' =>'riktheanullimhyrese','desc' =>'Rikthen faturat hyrese','category'=>'Faturat hyrese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'66','name' =>'paguajfaturenhyrese','desc' =>'Paguan faturat hyrese','category'=>'Faturat hyrese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'67','name' =>'listotransaksionethyrese','desc' =>'Liston transaksionet hyrese','category'=>'Faturat hyrese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Faturat Dalese.
            ['id'=>'114','name' =>'shitjeeshpejte','desc' =>'Lejo shitjen e shpejte','category'=>'Faturat dalese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'68','name' =>'listofaturatdalese','desc' =>'Liston faturat dalese','category'=>'Faturat dalese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'69','name' =>'shtofaturedalese','desc' =>'Shton fatura dalese','category'=>'Faturat dalese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'70','name' =>'shikofaturendalese','desc' =>'Shikon faturen dalese','category'=>'Faturat dalese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'71','name' =>'fshijfaturendalese','desc' =>'Fshin faturen dalese','category'=>'Faturat dalese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'72','name' =>'anullofaturedalese','desc' =>'Anullon faturen dalese','category'=>'Faturat dalese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'73','name' =>'riktheanullimdalese','desc' =>'Rikthen faturen dalese','category'=>'Faturat dalese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'74','name' =>'paguajfaturendalese','desc' =>'Paguan faturen dalese','category'=>'Faturat dalese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'75','name' =>'listotransaksionetdalese','desc' =>'Liston transaksionse dalese','category'=>'Faturat dalese','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Shpenzimet.
            ['id'=>'76','name' =>'listoshpenzimet','desc' =>'Liston shpenzimet','category'=>'Shpenzimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'77','name' =>'shtoshpenzim','desc' =>'Shton shpenzim','category'=>'Shpenzimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'78','name' =>'perditesoshepnzim','desc' =>'Perditeson shpenzimin','category'=>'Shpenzimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'79','name' =>'fshijshpenzim','desc' =>'Fshin shpenzimin','category'=>'Shpenzimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Profili furnitor.
            ['id'=>'80','name' =>'profilifurnitor','desc' =>'Shikon profilin e furnitorit','category'=>'Furnitoret','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Profili klientit.
            ['id'=>'81','name' =>'profiliklient','desc' =>'Shikon profilin e klientit','category'=>'Klientet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Gjendje magazine.
            ['id'=>'82','name' =>'lexogjendjemagazine','desc' =>'Shikon gjendjen e magazines','category'=>'Magazina','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Raportet.
            ['id'=>'83','name' =>'arketimshpenzime','desc' =>'Raport me arketim shpenzimesh','category'=>'Raportet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'84','name' =>'arketimshpenzimedate','desc' =>'Raport me data arketim shpenzimesh','category'=>'Raportet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'85','name' =>'grafikefurnitor','desc' =>'Raporte me furnitor','category'=>'Raportet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'86','name' =>'grafikefurnitordate','desc' =>'Raporte me furnitor me data','category'=>'Raportet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'87','name' =>'grafikeklient','desc' =>'Raporte me klient','category'=>'Raportet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'88','name' =>'grafikeklientdate','desc' =>'Raporte me klient me data','category'=>'Raportet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'89','name' =>'grafikeartikull','desc' =>'Raporte me artikuj','category'=>'Raportet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'90','name' =>'grafikeartikulldate','desc' =>'Raporte me artikuj me data','category'=>'Raportet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],

            // SEKSIONI I HOTELEVE.
            // Kategorite e dhomave.
            ['id'=>'110','name' =>'listkatdhomave','desc' =>'Liston kategorite e dhomave','category'=>'Kategorite e dhomave','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'111','name' =>'shtokatdhomave','desc' =>'Shton kategorin e dhomave','category'=>'Kategorite e dhomave','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'112','name' =>'perditesokatdhomave','desc' =>'Perditeson kategorin e dhomave','category'=>'Kategorite e dhomave','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'113','name' =>'fshijatdhomave','desc' =>'Fshin kategorite e dhomave','category'=>'Kategorite e dhomave','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Katet.
            ['id'=>'119','name' =>'listkatet','desc' =>'Liston katin','category'=>'Katet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'120','name' =>'shtokatin','desc' =>'Shton katin','category'=>'Katet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'121','name' =>'perditesokatin','desc' =>'Perditeson katin','category'=>'Katet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'122','name' =>'fshijatkatin','desc' =>'Fshin Katin','category'=>'Katet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Dhomat.
            ['id'=>'123','name' =>'listdhomat','desc' =>'Liston dhomat','category'=>'Dhomat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'124','name' =>'shtodhomen','desc' =>'Shton dhomen','category'=>'Dhomat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'125','name' =>'perditesodhomen','desc' =>'Perditeson dhomen','category'=>'Dhomat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'126','name' =>'fshijatdhomen','desc' =>'Fshin dhomen','category'=>'Dhomat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'145','name' =>'ndryshogjendjenedhomes','desc' =>'Ndrysho gjendjen e dhomes','category'=>'Dhomat','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Vaktet e rezervimit.
            ['id'=>'131','name' =>'listovaktetrezervimit','desc' =>'Liston vaktet e rezervimit','category'=>'Vaktet e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'132','name' =>'shtovaktrezervimi','desc' =>'Shton vakt rezervimi','category'=>'Vaktet e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'133','name' =>'perditesovaktrezervimi','desc' =>'Perditeson vakt rezervimi','category'=>'Vaktet e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'134','name' =>'fshijvaktrezervimi','desc' =>'Fshin vakt rezervimi','category'=>'Vaktet e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Burimet e rezervimit.
            ['id'=>'135','name' =>'listoburimerezervimi','desc' =>'Liston burimet e rezervimit','category'=>'Burimet e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'136','name' =>'shtoburimrezervimi','desc' =>'Shton burim rezervimi','category'=>'Burimet e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'137','name' =>'perditesoburimrezervimi','desc' =>'Perditeson burim rezervimi','category'=>'Burimet e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'138','name' =>'fshijburimrezervimi','desc' =>'Fshin burim rezervimi','category'=>'Burimet e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Rezervimet.
            ['id'=>'127','name' =>'rezervodhomen','desc' =>'Rezervon dhomen','category'=>'Rezervimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'128','name' =>'perditesorezervimin','desc' =>'Perditeson rezervimin','category'=>'Rezervimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'129','name' =>'anullorezervimin','desc' =>'Anullo rezervimin','category'=>'Rezervimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'130','name' =>'listorezervimet','desc' =>'Listo rezervimet','category'=>'Rezervimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'141','name' =>'shikokalendarinerezervimit','desc' =>'Shiko kalendarin e rezervimit','category'=>'Rezervimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'142','name' =>'ndryshostatusinrezervimit','desc' =>'Ndrysho statusin rezervimit','category'=>'Rezervimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'143','name' =>'shtoporosizervimit','desc' =>'Shto porosi rezervimit','category'=>'Rezervimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'144','name' =>'shtofaturerezervimi','desc' =>'Shto fature rezervimi','category'=>'Rezervimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'146','name' =>'shikorezervimin','desc' =>'Shiko rezervimin','category'=>'Rezervimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'157','name' =>'banakurezervimeve','desc' =>'Banaku rezervimeve','category'=>'Rezervimet','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Faturat e rezervimit.
            ['id'=>'147','name' =>'listofaturatrezervimit','desc' =>'Liston faturat','category'=>'Faturat e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'148','name' =>'anullofaturerezervimit','desc' =>'Anullon faturen','category'=>'Faturat e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'149','name' =>'riktheanullimrezervimit','desc' =>'Rikthen faturen','category'=>'Faturat e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'150','name' =>'paguajfaturenrezervimit','desc' =>'Paguan faturen','category'=>'Faturat e rezervimit','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Dashboard.
            ['id'=>'151','name' =>'dashboardmenaxhimbiznesi','desc' =>'Dashboard menaxhim biznesi','category'=>'Dashboard','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'152','name' =>'dashboardmenaxhimhoteli','desc' =>'Dashboard menaxhim hoteli','category'=>'Dashboard','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            // Eventi me kalendar.
            ['id'=>'153','name' =>'shikokalendareventin','desc' =>'Shiko kalendar eventin','category'=>'Kalendar eventi','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'154','name' =>'shtoeventnekalendar','desc' =>'Shto event ne kalendar','category'=>'Kalendar eventi','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'155','name' =>'perditesoeventnekalendar','desc' =>'Perditeso event ne kalendar','category'=>'Kalendar eventi','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
            ['id'=>'156','name' =>'fshijeventnekalendar','desc' =>'Fshij event ne kalendar','category'=>'Kalendar eventi','guard_name'=>'web','is_public'=>true,'created_at' => date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')],
        ]);
    }
}
