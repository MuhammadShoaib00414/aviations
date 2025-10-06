<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;


class CommentController extends Controller
{
    public function index()
    {
        return view('pages.apps.comments.index');
    }


    public function create(Request $request, $id = null)
    {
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

            Flasher::addSuccess('Comment updated');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);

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

            Flasher::addSuccess('Comment assigned');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);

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

                Flasher::addSuccess('Document deleted');
                $response = [
                    'flasher' => Flasher::render(),
                    'success' => true,
                ];
                return response()->json($response);

            } else {
                 Flasher::addError('File not found on server.');
                 $response = [
                     'flasher' => Flasher::render(),
                     'success' => false,
                 ];
                 return response()->json($response, 404);
            }
        }

         Flasher::addError('No document found to delete.');
            $response = [
                'flasher' => Flasher::render(),
                'success' => false,
            ];
            return response()->json($response, 404);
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

        Flasher::addSuccess('Document updated');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);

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

        $Comment->save();


        Flasher::addSuccess('Document uploaded.!');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);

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
                'module' => $comment->modules ?? '',
                'assigned_by' => $comment->assigned_by ?? '',
                'deadline' => $comment->deadline ?? '',
                'resource_name' => $comment->resource_name ?? '',
                'date' => $comment->date ?? '',
                'complete_at' => $comment->completed_date ?? '',
                'document' => $comment->document ?? '',
                'type' => $comment->type ?? '',
                'status' => $comment->status ?? '',
            ];
        });

        // Return DataTable response
        return datatables()->of($formattedComments)->make(true);
    }

    public function updateStatus(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        $fieldsToUpdate = ['resource_name', 'assigned_by', 'status'];

        foreach ($fieldsToUpdate as $field) {
            if ($request->filled($field)) {
                $comment->$field = $request->$field;
            }
        }

        $comment->save();

        Flasher::addSuccess('Status updated!');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);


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

        return response()->json(['message' => 'Comment updated']);
    }

    public function destroy($id)
    {
        // Find and delete the asset
        $comment = Comment::findOrFail($id);
        if ($comment->document && Storage::exists($comment->document)) {
            Storage::delete($comment->document);
        }
        $comment->delete();

        Flasher::addSuccess('Data deleted successfully!');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    // Ticket Open

    public function openTicket(Request $request)
    {
        return view('pages.apps.ticket-open.index');
    }

    public function getTicketsData(Request $request)
    {
        if ($request->ajax()) {
            $data = Comment::select('id', 'comment', 'resource_name', 'document','date', 'assigned_by','status')
                ->where('type', 'error')
                ->where('assigned_by', Auth::user()->name);


            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('date', function ($row) {
                    return $row->date ? Carbon::parse($row->date)->format('d-M-Y') : '';
                })
//                ->addColumn('resource', function ($row) {
//                    return $row->resource_name ?? 'N/A';
//                })
                ->addColumn('document', function ($row) {
                    if ($row->document) {
                        $docs = json_decode($row->document, true);
                        $btn = '<button class="blueBtn rounded w-70px viewDocBtn" data-docs=\''.json_encode($docs).'\'>View</button>';
                        return $btn;
                    }
                    return 'No Document';
                })
                ->addColumn('action', function ($row) {
                    if (auth()->user()->can('Error Reporting Delete')) {
                        return '
                            <button class="deleteBtn w-70px rounded deleteTicketBtn" data-id="'.$row->id.'">Delete</button>
                        ';
                    }
                    return '';
                })
                ->rawColumns(['document', 'action'])
                ->make(true);
        }
    }

    public function storeTicket(Request $request)
    {
        $request->validate([
            'comment' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);



        $Comment = new Comment();
        $Comment->comment = $request->comment;
        $Comment->date = now();
        $Comment->status = 'Pending';
        $Comment->assigned_by = auth()->user()->name;
        $Comment->resource_name = 'General'; // or any default value
        $Comment->type = $request->type;


        // Handle multiple images
        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('attachments'), $filename);
                $paths[] = 'attachments/' . $filename;
            }
            // Store as JSON in 'document' column
            $Comment->document = json_encode($paths);
        }

        $Comment->save();

        Flasher::addSuccess('Data submitted successfully!');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
    }

    public function deleteTicket($id)
    {
        $ticket = Comment::find($id);


        $ticket->delete();

        Flasher::addSuccess('Data deleted successfully!');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);

    }

    // Suggestion

    public function suggestionPage(Request $request)
    {
        return view('pages.apps.ticket-open.suggestion');
    }

    public function getSuggestionData(Request $request)
    {
        if ($request->ajax()) {
            $data = Comment::select('id', 'comment', 'resource_name', 'document','date', 'assigned_by','status')
                ->where('type', 'suggestion')
                ->where('assigned_by', Auth::user()->name);


            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('date', function ($row) {
                    return $row->date ? Carbon::parse($row->date)->format('d-M-Y') : '';
                })
//                ->addColumn('resource', function ($row) {
//                    return $row->resource_name ?? 'N/A';
//                })
                ->addColumn('document', function ($row) {
                    if ($row->document) {
                        $docs = json_decode($row->document, true);
                        $btn = '<button class="blueBtn rounded w-70px viewDocBtn" data-docs=\''.json_encode($docs).'\'>View</button>';
                        return $btn;
                    }
                    return 'No Document';
                })
                ->addColumn('action', function ($row) {
                    if (auth()->user()->can('Suggestion Reporting Delete')) {
                        return '
                            <button class="deleteBtn w-70px rounded deleteTicketBtn" data-id="'.$row->id.'">Delete</button>
                        ';
                    }
                    return '';
                })
                ->rawColumns(['document', 'action'])
                ->make(true);
        }
    }



}
