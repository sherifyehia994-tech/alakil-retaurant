<?php
namespace Api\Restaurant\Controllers;
use Api\Restaurant\Validations\Validator;

use Api\Restaurant\Core\Response;

use Api\Restaurant\Services\ApplicationSetting as ApplicationService;

class ApplicationSetting{
    public function  upsert(){
        if($_SERVER['REQUEST_METHOD'] != "POST"){
            Response::json([
              "status"=>false,
              "message"=>"Method Not Allowed"
            ]
            ,405);
            return;
        }

        $companyCode=trim($_POST["companyCode"] ?? "");
        $legalName = trim($_POST["legalName"] ?? "");
        $displayName = trim($_POST["displayName"] ?? "");
        $commercialRegistrationNo=trim($_POST["commercialRegistrationNo"] ?? '');
        $taxRegistrationNo = trim($_POST["taxRegistrationNo"] ?? '');
        $email = trim($_POST["email"] ?? "");
        $phone=trim($_POST["phone"] ?? "");
        $website=trim($_POST["website"] ?? "");
        $isActive=$_POST["isActive"] ?? null;
        $logoUrl=$_FILES["logoUrl"] ?? null;


   

$data = [
    "companyCode" => trim($_POST["companyCode"] ?? ""),
    "legalName" => trim($_POST["legalName"] ?? ""),
    "displayName" => trim($_POST["displayName"] ?? ""),
    "commercialRegistrationNo" => trim($_POST["commercialRegistrationNo"] ?? ""),
    "taxRegistrationNo" => trim($_POST["taxRegistrationNo"] ?? ""),
    "email" => trim($_POST["email"] ?? ""),
    "phone" => trim($_POST["phone"] ?? ""),
    "website" => trim($_POST["website"] ?? ""),
    "isActive" => $_POST["isActive"] ?? null
];

   


        $validation = new Validator();
  $rules = [
    'legalName' => ['required', 'string', 'min:3', 'max:200'],
    'companyCode' => ['required', 'string', 'min:3', 'max:30'],
    'displayName' => ['required', 'string', 'min:3', 'max:200'],
    'email' => ['required', 'email'],
    'phone' => ['required', 'string', 'min:9', 'max:15'],
    'commercialRegistrationNo' => ['number', 'min:0', 'max:14'],
    'taxRegistrationNo' => ['number', 'min:0', 'max:14'],
    'website' => ['string']
];

$validator = new Validator();

if (!$validator->validate($data, $rules)) {

    Response::json([
        "status" => false,
        "errors" => $validator->errors()
    ], 422);

    return;
}
   
    $logo_website_name=null;

    if($logoUrl != null){
        $logo_website_name=$logoUrl["name"];
        $logo_website_type=$logoUrl["type"];
        $logo_website_size=$logoUrl["size"] / (1024 * 1024);
        $logo_website_error=$logoUrl["error"];
        $logo_website_tmp_name=$logoUrl["tmp_name"];


        // !!!! Check On ImageProblem

        if($logo_website_error != UPLOAD_ERR_OK){
            Response::json([
                "status"=>false,
                "message"=>"فشل رفع الصورة"
            ],400);
            return;
        }

        // !!! CheckOnSize

        $maxSize=8;
        if($logo_website_size > $maxSize){
            Response::json([
                "status"=>false,
                "message"=>"غير مسموح لأن حجم الملف اكبر 8 ميجابايت"
            ],400);
            return;
        }



        //! CheckOnTypes
        $allowTypes=["jpeg","png","PNG","jpg","webp","gif","svg"];
        $isAllow=false;
        $typeNotAllowed=null;
        $extentionType=pathinfo($logo_website_name,PATHINFO_EXTENSION);

        foreach($allowTypes as $type){
            if($extentionType == $type){
                $isAllow=true;
            }
        }

        if(!$isAllow){
            Response::json([
                "status"=>false,
                "message"=>"نوع الملف غير مسموح بة $extentionType"
            ],400);
            return;
        }

        $logo_website_name = time() ."_" . $logo_website_name;
        move_uploaded_file($logo_website_tmp_name,__DIR__ ."/../Storage/settings/images/$logo_website_name");
    }

    $data["logoUrl"]=$logo_website_name;

    

    $result = ApplicationService::upsert($data);

if ($result["action"] === "created") {

    Response::json([
        "status" => true,
        "id"=>$result["id"],
        "message" => "تم حفظ بيانات الشركة بنجاح"
    ], 201);

} elseif ($result["action"] === "updated") {

    Response::json([
        "status" => true,
        "message" => "تم تعديل بيانات الشركة بنجاح"
    ], 200);

}
    }


    public function getAll(){
        if($_SERVER['REQUEST_METHOD'] != "GET"){
            return Response::json([
                "status"=>false,
                "message"=>"Method Not Allowed"
            ],405);
        }
        ApplicationService::getAll();        
    }
}




?>