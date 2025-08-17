<?php

if(!function_exists('res_data')){
    function res_data($data,$message='',$status=200){
        return response([
            'message'=>$message,
            'result'=>$data,
            'statusCode'=>$status,
            'status'=>in_array($status,[200,201,202])?'success':'faild',
        ],$status);
    }
    }

    if(!function_exists('findElement')){
        function findElement($id,$modelName){
            $element=$modelName::find($id);
            if($element){
                return 'founded';
            }
            else return "not_found";
        }
    }


if(!function_exists('myResponse')){
    function myResponse($message,$status){
        return response()->json([
            'message'=>$message,
            'status'=>in_array($status,[200,201,202])?'success':'faild',
            'statusCode'=>200,
        ]);
    }
}

if(!function_exists('PaginationShape')){
    function PaginationShape($items){
        return         $data=[
            'data'=>$items->getCollection()->toArray(),
            'pagination' => [
                'total' => $items->total(),
                'per_page' => $items->perPage(),
                'current_page' => $items->currentPage(),
                'pages_count' => $items->lastPage(),
            ],
        ];
    }
}
if(!function_exists('UploadFile')){
    function UploadFile($img,$location){
        $destinationPath = public_path('storage/' . $location);
        if (! file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }
        $image=$img;
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move($destinationPath, $imageName);

        $img= $location . '/' . $imageName;
        return $img;
    }

}
if(!function_exists('Lang')){
    function Lang(){
        $lang=request()->header('lang','ar');
        return $lang;
    }

}
