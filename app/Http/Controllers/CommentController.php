<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CommentController extends Controller
{
    public function index(){
        return view('pages.apps.comments.index');
    }



    public function create(Request $request, $id = null){
        // dd($request->all());
        $validated = $request->validate([
            'assigned_by' => 'nullable|string',
            'modules' => 'nullable|string',
            'comment' => 'required|string|max:255',
            'resource' => 'nullable|string',
            'date' => 'required|date',
            'deadline_date' => 'required|date',
            'document' => 'nullable|file|mimes:jpg,png,pdf|max:3048',
    ]);

    // if ($request->hasFile('document')) {
    //     $file = $request->file('document');
    //     $filename = time() . '.' . $file->getClientOriginalName();
    //     $file->move(public_path('comments'), $filename);
    //     $validated['document'] = 'comments/' . $filename;
    // }

    
    if ($request->hasFile('document')) {
        $file = $request->file('document');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('attachments'), $filename);
        $validated['document'] = 'attachments/' . $filename;
    }

    if ($id) {
        // Update existing comment
        $comment = Comment::findOrFail($id);

        // Remove old document if a new one is uploaded
        if (isset($validated['document']) && $comment->document && file_exists(public_path($comment->document))) {
            unlink(public_path($comment->document));
        }

        $comment->update([
            'assigned_by' => $validated['assigned_by'],
            'modules' => $validated['modules'],
            'comment' => $validated['comment'],
            'resource_name' => $validated['resource'],
            'date' => $validated['date'],
            'deadline' => $validated['deadline_date'],
            'document' => $validated['document'] ?? $comment->document,
        ]);

        return response()->json(['message' => 'Comment updated successfully'], 200);
    } else {
        // Create a new comment
        Comment::create([
            'assigned_by' => $validated['assigned_by'],
            'modules' => $validated['modules'],
            'comment' => $validated['comment'],
            'resource_name' => $validated['resource'],
            'date' => $validated['date'],
            'deadline' => $validated['deadline_date'],
            'document' => $validated['document'] ?? null,
        ]);

        return response()->json(['message' => 'Comment assigned successfully'], 201);
    }
}

public function deleteDocument($id)
{
    // Fetch the asset assignment by ID
    $Comment = Comment::where('id', $id)->firstOrFail();
    // dd($Comment);
    if ($Comment->document) {
        // Construct the full file path
        $filePath = public_path($Comment->document);

        // Check if the file exists
        if (file_exists($filePath)) {
            // Delete the file from the server
            unlink($filePath);
            $Comment->document = null; // Remove the file reference in the database
            $Comment->save();

            return response()->json(['message' => 'Document deleted successfully.']);
        } else {
            return response()->json(['message' => 'File not found on server.'], 404);
        }
    }

    return response()->json(['message' => 'No document found to delete.'], 404);
}
public function updateDocument(Request $request)
{
    $validated = $request->validate([
        'document_id' => 'required|exists:comments,id',
        'document' => 'required|file|mimes:jpg,png,pdf|max:2048',
    ]);
    $Comment = Comment::where('id', $validated['document_id'])->firstOrFail();
    // Delete the old document if it exists
    if ($Comment->document && Storage::exists($Comment->document)) {
        Storage::delete($Comment->document);
    }

    // if ($request->hasFile('document')) {
    //     $file = $request->file('document');
    //     $filename = time() . '.' . $file->getClientOriginalName();
    //     $file->move(public_path('comments'), $filename);
    //     $validated['document'] = 'comments/' . $filename;
    //     $Comment->document = 'comments/' . $filename;
    // }
    if ($request->hasFile('document')) {
        $file = $request->file('document');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('attachments'), $filename);
        $Comment->document = 'attachments/' . $filename;
    }
    // Save the updated assignment
    $Comment->save();

    return response()->json(['message' => 'Document updated successfully.']);
}

public function uploadDocument(Request $request)
{
    $validated = $request->validate([
        'document_id' => 'required|exists:comments,id',
        'document' => 'required|file|mimes:jpg,png,pdf|max:3048',
    ]);

    // $assignment = AssetAssignment::findOrFail($validated['assignment_id']);
    $Comment = Comment::where('id', $validated['document_id'])->firstOrFail();

    if ($request->hasFile('document')) {
        $file = $request->file('document');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('attachments'), $filename);
        $Comment->document = 'attachments/' . $filename;
    }
    // // Handle file upload
    // if ($request->hasFile('document')) {
    //     $file = $request->file('document');
    //     $filename = time() . '_' . $file->getClientOriginalName();
    //     $file->move(public_path('comments'), $filename);

        // Save the file path in the database
        // $Comment->document = 'comments/' . $filename;
        $Comment->save();
    // }

    return response()->json(['message' => 'Document uploaded successfully.']);
}

public function getComments(Request $request)
{
    // Fetch comments (eager load relationships if necessary)
    $query = Comment::query();

    // Apply filters based on the request parameters
    if ($request->has('resource') && $request->resource != '') {
        $query->where('resource_name', $request->resource);
    }

    if ($request->has('status') && $request->status != '') {
        $query->where('status', $request->status);
    }

    if ($request->has('from_date') && $request->from_date != '') {
        $query->where('date', '>=', $request->from_date);
    }

    if ($request->has('to_date') && $request->to_date != '') {
        $query->where('date', '<=', $request->to_date);
    }

    // Retrieve the data from the database
    $comments = $query->get();

    // Format data for DataTable
    $formattedComments = $comments->map(function ($comment) {
        return [
            'id' => $comment->id,
            'comment' => $comment->comment,
            'module' => $comment->modules ?? '' ,
            'assigned_by' => $comment->assigned_by ?? '' ,
            'deadline' => $comment->deadline ?? '' ,
            'resource_name' => $comment->resource_name ?? '',
            'date' => $comment->date ?? '',
            'complete_at' => $comment->completed_date ?? '',
            'document' => $comment->document ?? '',
            'status' => $comment->status ?? '',
        ];
    });

    // Return DataTable response
    return datatables()->of($formattedComments)->make(true);
}

public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|string|in:Done,Pending,In process',
    ]);
    
    $comment = Comment::findOrFail($id);
    $comment->status = $request->status;
    
    if ($request->status === 'Done') {
        $comment->completed_date = now()->toDateString(); 
    }
    
    $comment->save();



    return response()->json(['message' => 'Status updated successfully.']);
}

public function edit($id)
{
    $comment = Comment::findOrFail($id);

    return response()->json($comment);
}

public function update(Request $request, $id)
{
    $request->validate([
        'assigned_by' => 'nullable|string',
        'modules' => 'nullable|string',
        'comment' => 'required|string|max:255',
        'resource' => 'nullable|string',
        'date' => 'required|date',
        'deadline_date' => 'required|date',
        'document' => 'nullable|file|mimes:jpg,png,pdf|max:3048',
    ]);

    $comment = Comment::findOrFail($id);
    $comment->comment = $request->comment;
    $comment->modules = $request->modules;
    $comment->deadline = $request->deadline_date;
    $comment->assigned_by = $request->assigned_by;
    $comment->resource_name = $request->resource;
    $comment->date = $request->date;

    if ($request->hasFile('document')) {
        $file = $request->file('document');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('attachments'), $filename);
        $comment->document = 'attachments/' . $filename;
    }
    $comment->save();

    return response()->json(['message' => 'Comment updated successfully!']);
}

public function destroy($id)
{
    // Find and delete the asset
    $comment = Comment::findOrFail($id);
    if ($comment->document && Storage::exists($comment->document)) {
        Storage::delete($comment->document);
    }
    $comment->delete();

    return response()->json(['message' => 'Asset deleted successfully']);
}
}
