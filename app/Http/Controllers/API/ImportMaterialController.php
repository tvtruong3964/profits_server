<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Imports\MaterialImport;
use App\Models\Material;
use Illuminate\Http\Request;
use Excel;

class ImportMaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
//        return "test";
        $data = Material::orderBy('id', 'DESC')->get();
//        $data = DB::table('tbl_customer')->orderBy('CustomerID', 'DESC')->get();
        return $data;
//        return view('import_excel', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'select_file'  => 'required|mimes:xls,xlsx'
        ]);

        $path1 = $request->file('select_file')->store('temp');
        $path=storage_path('app').'/'.$path1;
        Excel::import(new MaterialImport, $path);

//        if($data->count() > 0)
//        {
//            foreach($data->toArray() as $key => $value)
//            {
//                foreach($value as $row)
//                {
//                    $insert_data[] = array(
//                        'sku'  => $row['sku'] ? $row['sku'] : rand(),
//                        'name'   => $row['name'],
//                        'unit'   => $row['unit'],
//                        'price'    => $row['price'],
//                    );
//                }
//            }
//
//            if(!empty($insert_data))
//            {
//                Material::insert($insert_data);
////                DB::table('tbl_customer')->insert($insert_data);
//            }
//        }
        return back()->with('success', 'Excel Data Imported successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
