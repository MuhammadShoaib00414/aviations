<?php

namespace App\Http\Controllers;

use App\Models\TempFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TempFileController extends Controller
{
    public function store(Request $request)
    {

        $file = $request->file;

        if (!empty($file)) {

            


            $temp = new TempFile();
            $temp->name = "null";
            $temp->save();

            $OriginalName = $file->getClientOriginalName();
            $ext = $file->getClientOriginalExtension();
            $FileName = $temp->id . '-' . time() . '.' . $ext;

            $temp->name = $FileName;
            $temp->save();

            $file->move(public_path() . '/temp', $FileName);

            return response()->json([
                "status" => true,
                "FileId" => $temp->id,
                "FileName" => $OriginalName,
                "Name" => $FileName,
                "filePath" => asset('temp/' . $FileName),
            ]);
        }
    }

    public function delete(Request $request)
    {

        $id = $request->fileId;

        $tempFiles = TempFile::whereIn("id", $id)->get();
        if (!empty($tempFiles)) {

            foreach ($tempFiles as $tempFile) {

                if (File::exists(public_path("temp/" . $tempFile->name))) {
                    File::delete(public_path("temp/" . $tempFile->name));
                }

                $tempFile->delete();
            }

            return response()->json([
                "status" => true,
                "msg" => "Temp File Deleted Successfully"
            ]);
        } else {

            return response()->json([
                "status" => false,
                "msg" => "Temp File Not Found"
            ]);
        }
    }
}
