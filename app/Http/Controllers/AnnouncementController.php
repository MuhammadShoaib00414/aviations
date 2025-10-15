<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airport;
use App\Models\Announcement;
use App\Models\AnnouncementAttachment;
use App\Models\Department;
use App\Models\HRM\Employee;
use App\Models\Module;
use App\Models\Position;
use App\Models\TempFile;
use App\Rules\BannerImageDimensions;
use App\Rules\ThumbnailImageDimensions;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Exception;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    private function resizeAndSaveImage($sourcePath, $destinationPath, $width, $height, $quality = 70)
    {
        // Check if GD is available
        if (!function_exists('imagecreatetruecolor')) {
            throw new Exception("GD Library is not enabled!");
        }

        // Get image info
        $imageInfo = getimagesize($sourcePath);
        $mimeType = $imageInfo['mime'];

        // Create image resource
        switch ($mimeType) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($sourcePath);
                break;
            case 'image/webp':
                $image = imagecreatefromwebp($sourcePath);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($sourcePath);
                break;
            default:
                throw new Exception("Unsupported image type: $mimeType");
        }

        $newImage = imagecreatetruecolor($width, $height);

        if ($mimeType == 'image/png' || $mimeType == 'image/webp') {
            imagecolortransparent($newImage, imagecolorallocatealpha($newImage, 0, 0, 0, 127));
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
        }

        $originalWidth = imagesx($image);
        $originalHeight = imagesy($image);

        $originalAspect = $originalWidth / $originalHeight;
        $newAspect = $width / $height;

        if ($originalAspect >= $newAspect) {
            $cropWidth = $originalHeight * $newAspect;
            $cropHeight = $originalHeight;
            $srcX = ($originalWidth - $cropWidth) / 2;
            $srcY = 0;
        } else {
            $cropWidth = $originalWidth;
            $cropHeight = $originalWidth / $newAspect;
            $srcX = 0;
            $srcY = ($originalHeight - $cropHeight) / 2;
        }

        imagecopyresampled(
            $newImage,
            $image,
            0,
            0,
            $srcX,
            $srcY,
            $width,
            $height,
            $cropWidth,
            $cropHeight
        );

        switch ($mimeType) {
            case 'image/jpeg':
                imagejpeg($newImage, $destinationPath, $quality);
                break;
            case 'image/png':
                imagepng($newImage, $destinationPath, round(9 * $quality / 100));
                break;
            case 'image/webp':
                imagewebp($newImage, $destinationPath, $quality);
                break;
            case 'image/gif':
                imagegif($newImage, $destinationPath, $quality);
                break;
        }

        imagedestroy($image);
        imagedestroy($newImage);

        return true;
    }

    public function index(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $departments = Department::orderBy('name', "ASC")->get();
        $positions = Position::orderBy('name', 'ASC')->get();
        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->where('handling_airport', 1)->orderBy('name', "ASC")->get();
        $allAirports = Airport::where('handling_airport', 1)->orderBy('name', "ASC")->get();

        // Save User Visit Activity Here

        $module = Module::where('name', 'General Announcement')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        return view('pages.apps.announcement.index', compact('departments', 'airports', 'positions','allAirports'));
    }


    public function getAnnouncementData(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        if ($request->ajax()) {
            $announcements = Announcement::query()->with('attachments');


            $announcements = $announcements->get()->filter(function ($announcement) use ($AuthEmployeeAirportIds) {
                if (empty($announcement->station_id) || $announcement->station_id == '[]') {
                    return true;
                }

                $stationIds = json_decode($announcement->station_id, true) ?? [];

                return count(array_intersect($stationIds, $AuthEmployeeAirportIds)) > 0;
            });
            return DataTables::of($announcements)
                ->addColumn('thumbnail', function ($row) {
                    $path = 'announcementFiles/thumbnail/' . $row->thumbnail;
                    $html = (isset($row->thumbnail) && file_exists(public_path($path))) ? '<img src="' . asset($path) . '" class="img-thumbnail" alt="...">' : '';
                    return $html;
                })
                ->addColumn('banner', function ($row) {
                    $path = 'announcementFiles/banner/' . $row->banner_img;
                    $html = (isset($row->banner_img) && file_exists(public_path($path))) ? '<img src="' . asset($path) . '" class="img-thumbnail" alt="...">' : '';
                    return $html;
                })
                ->addColumn('card', function ($row) {
                    $path = '/announcementFiles/card/' . $row->card_img;
                    $html = (isset($row->card_img) && file_exists(public_path($path))) ? '<img src="' . asset($path) . '" class="img-thumbnail" alt="...">' : '';
                    return $html;
                })
                ->addColumn('thumbnail_path', function ($row) {
                    return $row->thumbnail;
                })
                ->addColumn('banner_image', function ($row) {
                    return $row->banner_img;
                })
                ->addColumn('card_image', function ($row) {
                    return $row->card_img;
                })
                ->addColumn('attachments', function ($row) {
                    $canEdit   = auth()->user()->can('Announcement Attachment Edit');
                    $canView   = auth()->user()->can('Announcement Attachment View');
                    $canDelete = auth()->user()->can('Announcement Attachment Delete');

                    $html = '';

                    foreach ($row->attachments as $attachment) {
                        $filePath = $attachment['file_path'];
                        $fileId   = $attachment['id'];

                        $html .= ' <div class="btn-group btn-group-sm" role="group">';

                        // ---- Edit ----
                        if ($canEdit) {
                            $editClass = (!$canView && !$canDelete) ? 'rounded' : 'rounded-start';
                            $html .= '<button class="editBtn w-45px attachment-edit-btn editDocument ' . $editClass . '" data-id="' . $fileId . '">Edit</button>';
                        }

                        // ---- View ----
                        if ($canView) {
                            if (!$canDelete && $canEdit) {
                                $viewClass = 'rounded-end';
                            } elseif (!$canDelete && !$canEdit) {
                                $viewClass = 'rounded';
                            } else {
                                $viewClass = '';
                            }

                            $html .= '<button class="blueBtn w-45px attachment-view-btn viewDocument ' . $viewClass . '" data-name="' . $row->title . '" data-url="' . $filePath . '">View</button>';
                        }

                        // ---- Delete ----
                        if ($canDelete) {
                            $deleteClass = (!$canView && !$canEdit) ? 'rounded' : 'rounded-end';
                            $html .= '<button class="deleteBtn w-45px attachment-delete-btn deleteDocument ' . $deleteClass . '" data-id="' . $fileId . '">Delete</button>';
                        }

                        $html .= '   </div>
                        ';
                    }

                    return $html;
                })

                ->addColumn('attachments_path', function ($row) {
                    return $row->attachments->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'file_path' => $item->file_path,
                        ];
                    })->toArray();
                })
                ->addColumn('station', function ($row) use ($AuthEmployeeAirportIds) {
                    $ids = json_decode($row->station_id, true);
                    $ids = is_array($ids) ? $ids : explode(',', $row->station_id);
                    $ids = array_filter((array) $ids);
                    $names = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $ids)->pluck('iata_code')->toArray();
                    return '<div style="display: flex; gap: 8px;">' . implode(' | ', $names) . '</div>';
                })
                ->addColumn('station_id', function ($row) {
                    return html_entity_decode($row->station_id);;
                })

                ->addColumn('departments', function ($row) {
                    $ids = json_decode($row->departments_id, true);
                    $ids = is_array($ids) ? $ids : explode(',', $row->departments_id);
                    $ids = array_filter((array) $ids);
                    $names = Department::whereIn('id', $ids)->pluck('abbr')->toArray();
                    return '<div style="display: flex; gap: 8px;">' . implode(' | ', $names) . '</div>';
                })

                ->addColumn('department_id', function ($row) {
                    return html_entity_decode($row->departments_id);
                })

                ->addColumn('positions', function ($row) {
                    $ids = json_decode($row->position_id, true);
                    $ids = is_array($ids) ? $ids : explode(',', $row->position_id);
                    $ids = array_filter((array) $ids);
                    $names = Position::whereIn('id', $ids)->pluck('name')->toArray();
                    return '<div style="display: flex; gap: 8px;">' . implode('</div><div>', $names) . '</div>';
                })

                ->addColumn('position_id', function ($row) {
                    return html_entity_decode($row->position_id);
                })
                ->addColumn('announcement_date', function ($row) {
                    return Carbon::parse($row->announcement_date)->format('Y-m-d');
                })
                ->addColumn('announcement_date_input', function ($row) {
                    return $row->announcement_date;
                })
                ->addColumn('end_date', function ($row) {
                    return Carbon::parse($row->end_date)->format('Y-m-d');
                })
                ->addColumn('end_date_input', function ($row) {
                    return $row->end_date;
                })
                ->addColumn('updated_by', function ($row) {
                    $employee = Employee::where('user_id', $row->updated_by)->first(["id", "name"]);
                    return  $employee ? $employee->name : '';
                })
                ->addColumn('updated_by_date', function ($row) {
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i') : '';
                })
                ->addColumn('created_by', function ($row) {
                    $employee = Employee::where('user_id', $row->created_by)->first(["id", "name"]);
                    return  $employee ? $employee->name : '';
                })
                ->addColumn('created_by_date', function ($row) {
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i') : '';
                })

                ->addColumn('action', function ($row) {
                    $id = $row->id;
                    $buttons = '<div class="btn-group btn-group-sm" role="group">';

                    // Edit Button - Only if user has permission
                    if (auth()->user()->can('Announcements Edit')) {
                        $buttons .= '<button data-id="' . $id . '" 
                class="editBtn announcement-edit-btn rounded-start w-45px">
                Edit</button>';
                    }

                    // Delete Button - Only if user has permission
                    if (auth()->user()->can('Announcements Delete')) {
                        $buttons .= '<button data-id="' . $id . '" 
                class="deleteBtn announcement-delete-btn rounded-end w-45px">
                Delete</button>';
                    }

                    $buttons .= '</div>';

                    return $buttons;
                })
                ->addColumn('critical_announcement', function ($row) {

                    if ($row->critical_announcement == 'yes') {

                        return '✔️';
                    } else if ($row->critical_announcement == 'no') {
                        return '❌';
                    } else {
                        return '';
                    }
                })
                ->addColumn('critical_announcement_value', function ($row) {

                    return $row->critical_announcement;
                })


                ->rawColumns(['station_id', 'station', 'departments', 'positions', 'department_id', 'position_id', 'action', 'thumbnail', 'banner', 'card', 'attachments'])
                ->make(true);
        }
    }


    public function getPosition(Request $request)
    {
        $DepartmentId = $request->DepartmentId;

        $positions = Position::whereIn('department_id', $DepartmentId)->orderBy('name', "ASC")->get();

        return response()->json([
            'status' => true,
            'positions' => $positions,
        ]);
    }


    public function store(Request $request)
    {

        // Validate Data Here

        $Validation = Validator::make($request->all(), [
            'title' => ['required', 'min:3', 'max:255'],
            'announcement' => ['required', 'min:3'],
            'critical_announcement' => ['nullable', 'in:yes,no'],
            'department_id' => ['required', 'array'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp'],
            'banner_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp'],
            'card_img' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp'],
            'position_id' => ['required'],
            'station_id' => ['required'],
            'announcement_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:announcement_date'],
        ]);




        if ($Validation->fails()) {

            Flasher::addError("Validation Error");

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'errors' => $Validation->errors(),
            ]);
        }

        $AttachmentFiles = is_array($request->file_array) ? count($request->file_array) : 0;
        if ($AttachmentFiles > 5) {
            Flasher::addError("You can only upload up to 5 Attachment Files");
            return response()->json([
                'status' => true,
                'flasher' =>  Flasher::render(),
            ]);
        }

        // Store Data Here

        // Thumbnail & Banner Work Here

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->thumbnail;
            $thumbnailext = $thumbnail->getClientOriginalExtension();
            $ThumbnailImgName = time() . '.' . $thumbnailext;
            $thumbnailPath = public_path('/announcementFiles/thumbnail/' . $ThumbnailImgName);



            $this->resizeAndSaveImage($request->thumbnail->getRealPath(), $thumbnailPath, 300, 300, 80);
        }

        if ($request->hasFile('card_img')) {
            $CardImg = $request->card_img;
            $CardImgext = $CardImg->getClientOriginalExtension();
            $CardImgName = time() . '.' . $CardImgext;
            $CardImagePath = public_path('/announcementFiles/card/' . $CardImgName);



            $this->resizeAndSaveImage($request->card_img->getRealPath(), $CardImagePath, 300, 300, 80);
        }



        if ($request->hasFile('banner_image')) {
            $BannerImg = $request->banner_image;
            $Bannerext = $BannerImg->getClientOriginalExtension();
            $BannerImgName = time() . '.' . $Bannerext;
            $BannerImgPath = public_path('/announcementFiles/banner/' . $BannerImgName);


            $this->resizeAndSaveImage($request->banner_image->getRealPath(), $BannerImgPath, 800, 400, 80);
        }




        $announcement = new Announcement();
        $announcement->title = $request->title;
        $announcement->announcement = $request->announcement;
        $announcement->critical_announcement = $request->critical_announcement ?? 'no';
        $announcement->thumbnail = $ThumbnailImgName ?? null;
        $announcement->card_img = $CardImgName ?? null;
        $announcement->banner_img = $BannerImgName ?? null;
        // $announcement->departments_id = json_encode($request->department_id);
        // $announcement->position_id = json_encode($request->position_id);
        // $announcement->station_id = json_encode($request->station_id);
        $announcement->announcement_date = $request->announcement_date;
        $announcement->end_date = $request->end_date;
        $announcement->created_by = auth()->user()->id;
        $announcement->created_by_time = now();
        $announcement->save();

        $airportIds = $request->station_id;
        if (is_array($airportIds)) {
            $filteredIds = array_filter($airportIds, function ($value) {
                return $value !== 'select-all';
            });

            $jsonData = json_encode(array_values($filteredIds));

            $announcement->station_id = $jsonData;
            $announcement->save();
        }


        $departmentIds = $request->department_id;
        if (is_array($departmentIds)) {
            $filteredIds = array_filter($departmentIds, function ($value) {
                return $value !== 'select-all';
            });

            // JSON mein convert karna
            $jsonData = json_encode(array_values($filteredIds));

            $announcement->departments_id = $jsonData;
            $announcement->save();
        }

        $positionIds = $request->position_id;
        if (is_array($positionIds)) {
            $filteredIds = array_filter($positionIds, function ($value) {
                return $value !== 'select-all';
            });

            $jsonData = json_encode(array_values($filteredIds));

            $announcement->position_id = $jsonData;
            $announcement->save();
        }



        $stations = !empty($request->station_id) ? Airport::whereIn('id', $request->station_id)->pluck('iata_code')->toArray() : [];
        $departments = !empty($request->department_id) ? Department::whereIn('id', $request->department_id)->pluck('name')->toArray() : [];
        $positions = !empty($request->position_id) ? Position::whereIn('id', $request->position_id)->pluck('name')->toArray() : [];


        $CreatedValue = [
            ['key' => 'Title', 'value' =>  $request->filled('title') ? $request->input('title') : 'N/A'],
            ['key' => 'Announcement', 'value' =>  $request->filled('announcement') ? $request->input('announcement') : 'N/A'],
            ['key' => 'Critical Announcement', 'value' =>  $request->filled('critical_announcement') && $request->critical_announcement  ? '✅' : '❌'],
            ['key' => 'Thumbnail Image', 'value' =>  $request->hasFile('thumbnail')  ? '✅' : '❌'],
            ['key' => 'Card Image', 'value' =>  $request->hasFile('card_img')  ? '✅' : '❌'],
            ['key' => 'Banner Image', 'value' =>  $request->hasFile('banner_image')  ? '✅' : '❌'],
            ['key' => 'Attachments', 'value' => !empty($request->file_array) ? (count($request->file_array) . ' file(s) uploaded') : 'No attachments'],
            ['key' => 'Stations', 'value' =>  !empty($stations) ? implode(', ', $stations) : 'N/A'],
            ['key' => 'Departments', 'value' =>  !empty($departments) ? implode(', ', $departments) : 'N/A'],
            ['key' => 'Positions', 'value' =>  !empty($positions) ? implode(', ', $positions) : 'N/A'],
            ['key' => 'Announcement Date', 'value' =>  $request->filled('announcement_date') ? Carbon::parse($request->input('announcement_date'))->format('Y-m-d') : 'N/A'],
            ['key' => 'End Date', 'value' =>  $request->input('end_date') ? Carbon::parse($request->input('end_date'))->format('Y-m-d') : 'N/A'],
        ];

        $module = Module::where('name', 'General Announcement')->first();



        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $request->filled('title') ? $request->input('title') : 'N/A',
            ]
        );





        // Upload Attachments here

        if (!empty($request->file_array)) {
            foreach ($request->file_array as $tempfileid) {

                $tempFileInfo = TempFile::find($tempfileid);
                $extArray = explode('.', $tempFileInfo->name);
                $ext = last($extArray);
                $Attachment = new AnnouncementAttachment();
                $Attachment->announcement_id = $announcement->id;
                $Attachment->file_path = "null";
                $Attachment->save();


                $AttachmentName = $announcement->id . '-' . $Attachment->id . '-' . time() . '.' . $ext;


                $from = public_path('temp/' . $tempFileInfo->name);
                $to = public_path('announcementFiles/attachments/' . $AttachmentName);


                if (!file_exists(public_path('announcementFiles/attachments'))) {
                    mkdir(public_path('announcementFiles/attachments'), 0777, true);
                }


                rename($from, $to);


                $Attachment->file_path = $AttachmentName;
                $Attachment->save();


                // $tempFileInfo->delete();
            }
        }

        Flasher::addSuccess("Announcement Created");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
    }



    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $id = $request->id;
        $announcement = Announcement::find($id);

        if (!$announcement) {
            Flasher::addError("Announcement not found");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
            ]);
        }

        // Validate Data Here

        $Validation = Validator::make($request->all(), [
            'title' => ['required', 'min:3', 'max:255'],
            'announcement' => ['required', 'min:3'],
            'critical_announcement' => ['nullable', 'in:yes,no'],
            'department_id' => ['required', 'array'],
            'thumbnail' => ['nullable', 'image'],
            'banner_image' => ['nullable', 'image'],
            'card_img' => ['nullable', 'image'],
            'position_id' => ['required'],
            'station_id' => ['required'],
            'announcement_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:announcement_date'],
        ]);


        if ($Validation->fails()) {

            Flasher::addError("Validation Error");

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'errors' => $Validation->errors(),
            ]);
        }


        $TotalattachmentFiles = AnnouncementAttachment::where('announcement_id', $announcement->id)->count();

        if ($TotalattachmentFiles == 5) {
            Flasher::addError("You can only upload up to 5 Attachment Files");

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
            ]);
        }


        // Save User Activity Here


        // Set old values for activity log (before update)
        $stations = !empty($announcement->station_id) ? Airport::whereIn('id', json_decode($announcement->station_id, true))->pluck('iata_code')->toArray() : [];
        $departments = !empty($announcement->departments_id) ? Department::whereIn('id', json_decode($announcement->departments_id, true))->pluck('name')->toArray() : [];
        $positions = !empty($announcement->position_id) ? Position::whereIn('id', json_decode($announcement->position_id, true))->pluck('name')->toArray() : [];
        $attachmentsCount = AnnouncementAttachment::where('announcement_id', $announcement->id)->count();

        $oldValues = [
            'Title' => $announcement->title ?? 'N/A',
            'Announcement' => $announcement->announcement ?? 'N/A',
            'Critical Announcement' => ($announcement->critical_announcement === 'yes') ? '✅' : '❌',
            'Thumbnail Image' => !empty($announcement->thumbnail) ? '✅' : '❌',
            'Card Image' => !empty($announcement->card_img) ? '✅' : '❌',
            'Banner Image' => !empty($announcement->banner_img) ? '✅' : '❌',
            'Attachments' => $attachmentsCount > 0 ? ($attachmentsCount . ' file(s) uploaded') : 'No attachments',
            'Stations' => !empty($stations) ? implode(', ', $stations) : 'N/A',
            'Departments' => !empty($departments) ? implode(', ', $departments) : 'N/A',
            'Positions' => !empty($positions) ? implode(', ', $positions) : 'N/A',
            'Announcement Date' => $announcement->announcement_date ? Carbon::parse($announcement->announcement_date)->format('Y-m-d') : 'N/A',
            'End Date' => $announcement->end_date ? Carbon::parse($announcement->end_date)->format('Y-m-d') : 'N/A',
        ];



        $newValues = [
            'Title' => $request->title ?? 'N/A',
            'Announcement' => $request->announcement ?? 'N/A',
            'Critical Announcement' => ($request->critical_announcement === 'yes') ? '✅' : '❌',
            'Thumbnail Image' => $request->hasFile('thumbnail') || !empty($announcement->thumbnail) ? '✅' : '❌',
            'Card Image' => $request->hasFile('card_img') || !empty($announcement->card_img) ? '✅' : '❌',
            'Banner Image' => $request->hasFile('banner_image') || !empty($announcement->banner_img) ? '✅' : '❌',
            'Attachments' => !empty($request->file_array) ? (count($request->file_array) . ' file(s) uploaded') : 'No attachments',
            'Stations' => !empty($request->station_id) ? implode(', ', Airport::whereIn('id', (array)$request->station_id)->pluck('iata_code')->toArray()) : 'N/A',
            'Departments' => !empty($request->department_id) ? implode(', ', Department::whereIn('id', (array)$request->department_id)->pluck('name')->toArray()) : 'N/A',
            'Positions' => !empty($request->position_id) ? implode(', ', Position::whereIn('id', (array)$request->position_id)->pluck('name')->toArray()) : 'N/A',
            'Announcement Date' => $request->announcement_date ? Carbon::parse($request->announcement_date)->format('Y-m-d') : 'N/A',
            'End Date' => $request->end_date ? Carbon::parse($request->end_date)->format('Y-m-d') : 'N/A',
        ];


        $changedValues = [];
        foreach ($newValues as $key => $newValue) {
            if ($oldValues[$key] != $newValue) {
                $changedValues[] = [
                    'key' => $key,
                    'old_value' => $oldValues[$key],
                    'new_value' => $newValue
                ];
            }
        }


        if (!empty($changedValues)) {
            $module = Module::where('name', 'General Announcement')->first();


            $previousValues = [];
            $updatedValues = [];

            foreach ($changedValues as $change) {
                $previousValues[] = [
                    'key' => $change['key'],
                    'value' => $change['old_value']
                ];

                $updatedValues[] = [
                    'key' => $change['key'],
                    'value' => $change['new_value']
                ];
            }

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'createdValue' =>  $previousValues,
                    'updatedValue' =>   $updatedValues,
                    'name' => $request->title ? $request->title : 'N/A',
                ]
            );
        }

        // Update Here

        $announcement->title = $request->title;
        $announcement->announcement = $request->announcement;
        $announcement->critical_announcement = $request->critical_announcement ?? 'no';
        // $announcement->departments_id = json_encode($request->department_id);
        // $announcement->position_id = json_encode($request->position_id);
        // $announcement->station_id = json_encode($request->station_id);
        $announcement->end_date = $request->end_date;
        $announcement->announcement_date = $request->announcement_date;
        $announcement->updated_by = auth()->user()->id;
        $announcement->updated_by_time = now();

        $airportIds = $request->station_id;
        if (is_array($airportIds)) {
            $filteredIds = array_filter($airportIds, function ($value) {
                return $value !== 'select-all';
            });

            $jsonData = json_encode(array_values($filteredIds));

            $announcement->station_id = $jsonData;
            $announcement->save();
        }


        $departmentIds = $request->department_id;
        if (is_array($departmentIds)) {
            $filteredIds = array_filter($departmentIds, function ($value) {
                return $value !== 'select-all';
            });

            // JSON mein convert karna
            $jsonData = json_encode(array_values($filteredIds));

            $announcement->departments_id = $jsonData;
            $announcement->save();
        }

        $positionIds = $request->position_id;
        if (is_array($positionIds)) {
            $filteredIds = array_filter($positionIds, function ($value) {
                return $value !== 'select-all';
            });

            $jsonData = json_encode(array_values($filteredIds));

            $announcement->position_id = $jsonData;
            $announcement->save();
        }

        if ($request->hasFile('thumbnail')) {
            $oldThumbnailImage = $announcement->thumbnail;

            if (File::exists(public_path("announcementFiles/thumbnail/" . $oldThumbnailImage))) {
                File::delete(public_path("announcementFiles/thumbnail/" . $oldThumbnailImage));
            }



            $thumbnail = $request->thumbnail;
            $ext = $thumbnail->getClientOriginalExtension();
            $ImageName = time() . '-' . uniqid() . '.' . $ext;
            $thumbnailImgPath = public_path('/announcementFiles/thumbnail/' . $ImageName);

            $this->resizeAndSaveImage($request->thumbnail->getRealPath(), $thumbnailImgPath, 300, 300, 80);

            $announcement->thumbnail = $ImageName;
        }


        if ($request->hasFile('card_img')) {
            $oldCardImage = $announcement->card_img;

            if (File::exists(public_path("announcementFiles/card/" . $oldCardImage))) {
                File::delete(public_path("announcementFiles/card/" . $oldCardImage));
            }



            $card = $request->card_img;
            $ext = $card->getClientOriginalExtension();
            $ImageName = time() . '-' . uniqid() . '.' . $ext;
            $cardImgPath = public_path('/announcementFiles/card/' . $ImageName);

            $this->resizeAndSaveImage($request->card_img->getRealPath(), $cardImgPath, 300, 300, 80);

            $announcement->card_img = $ImageName;
        }

        if ($request->hasFile('banner_image')) {

            $OldbannerImgName = $announcement->banner_img;

            if (File::exists(public_path("announcementFiles/banner/" . $OldbannerImgName))) {
                File::delete(public_path("announcementFiles/banner/" . $OldbannerImgName));
            }

            $banner = $request->banner_image;
            $ext = $banner->getClientOriginalExtension();
            $ImageName = time() . '-' . uniqid() . '.' . $ext;
            $bannerImgPath = public_path('/announcementFiles/banner/' . $ImageName);

            $this->resizeAndSaveImage($request->banner_image->getRealPath(), $bannerImgPath, 800, 400, 80);

            $announcement->banner_img = $ImageName;
        }





        if (!empty($request->file_array)) {
            foreach ($request->file_array as $tempfileid) {

                $tempFileInfo = TempFile::find($tempfileid);
                $extArray = explode('.', $tempFileInfo->name);
                $ext = last($extArray);
                $Attachment = new AnnouncementAttachment();
                $Attachment->announcement_id = $announcement->id;
                $Attachment->file_path = "null";
                $Attachment->save();


                $AttachmentName = $announcement->id . '-' . $Attachment->id . '-' . time() . '.' . $ext;


                $from = public_path('temp/' . $tempFileInfo->name);
                $to = public_path('announcementFiles/attachments/' . $AttachmentName);


                if (!file_exists(public_path('announcementFiles/attachments'))) {
                    mkdir(public_path('announcementFiles/attachments'), 0777, true);
                }


                rename($from, $to);


                $Attachment->file_path = $AttachmentName;
                $Attachment->save();


                // $tempFileInfo->delete();
            }
        }

        $announcement->update();



        Flasher::addSuccess("Announcement Updated");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
    }


    public function destroy(Request $request)
    {
        $id = $request->id;
        $announcement = Announcement::find($id);

        if (!$announcement) {
            Flasher::addError("Announcement not found");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
            ]);
        }

        $attachments  = AnnouncementAttachment::where("announcement_id", $announcement->id)->get();

        if (!empty($attachments)) {
            foreach ($attachments as $attachment) {
                if (File::exists(public_path("announcementFiles/attachments/" . $attachment->file_path))) {
                    File::delete(public_path("announcementFiles/attachments/" . $attachment->file_path));
                }

                $attachment->delete();
            }
        }

        if (File::exists(public_path("announcementFiles/thumbnail/" . $announcement->thumbnail))) {
            File::delete(public_path("announcementFiles/thumbnail/" . $announcement->thumbnail));
        }

        if (File::exists(public_path("announcementFiles/card/" . $announcement->card_img))) {
            File::delete(public_path("announcementFiles/card/" . $announcement->card_img));
        }

        if (File::exists(public_path("announcementFiles/banner/" . $announcement->banner_img))) {
            File::delete(public_path("announcementFiles/banner/" . $announcement->banner_img));
        }

        // Save User Activity Here

        $module = Module::where('name', 'General Announcement')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  $announcement != null ? $announcement->title : '',
            ]
        );

        $announcement->delete();

        Flasher::addSuccess("Announcement Deleted");

        return response()->json([
            "status" => true,
            "flasher" => Flasher::render(),
        ]);
    }

    public function AttachmentDelete(Request $request)
    {

        $id  = $request->id;
        $attachment = AnnouncementAttachment::find($id);

        if (!$attachment) {
            Flasher::addError("Attachment not found");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
            ]);
        }

        if (File::exists(public_path("announcementFiles/attachments/" . $attachment->file_path))) {
            File::delete(public_path("announcementFiles/attachments/" . $attachment->file_path));
        }

        // Save User Activity Here

        $module = Module::where('name', 'Announcement Attachment')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' =>  'Attachment Deleted',
            ]
        );

        $attachment->delete();

        Flasher::addSuccess("Attachment Deleted");

        return response()->json([
            "status" => true,
            "flasher" => Flasher::render(),
        ]);
    }

    public function AttachmentUpdate(Request $request)
    {


        $Validation = Validator::make($request->all(), [
            'attachment_file' => "required"
        ]);

        if ($Validation->fails()) {
            Flasher::addError("Validation Error");

            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'errors' => $Validation->errors(),
            ]);
        }

        $id  = $request->attachment_id;
        $attachment = AnnouncementAttachment::find($id);

        if (!$attachment) {
            Flasher::addError("Attachment not found");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
            ]);
        }



        if ($request->hasFile('attachment_file')) {
            $oldFile = $attachment->file_path;
            $parts = explode('-', $oldFile);
            $FirstValue = $parts[0];

            $attachmentFile = $request->attachment_file;
            $ext = $attachmentFile->getClientOriginalExtension();
            $ImageName =  $FirstValue . '-' . $attachment->id . '-' . time() . '.' . $ext;
            $attachmentFile->move(public_path() . '/announcementFiles/attachments', $ImageName);

            if (File::exists(public_path("announcementFiles/attachments/" . $attachment->file_path))) {
                File::delete(public_path("announcementFiles/attachments/" . $attachment->file_path));
            }
            $attachment->file_path = $ImageName;
            $attachment->update();

            // Save User Activity Here

            $module = Module::where('name', 'Announcement Attachment')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Updated',
                    'name' =>  'Attachment Updated',
                ]
            );

            Flasher::addSuccess("Attachment File Updated");
            return response()->json([
                "status" => true,
                "flasher" => Flasher::render(),
            ]);
        } else {

            Flasher::addError("You can only upload a file");
            return response()->json([
                "status" => false,
                "flasher" => Flasher::render(),
            ]);
        }
    }

    public function AnnouncementDashboard(Request $request)
    {

        $todayDate = Carbon::today()->toDateString();
        $employee = Employee::where('user_id', \Auth::user()->id)->first();
        $employee = Employee::find($employee->id);

        $announcements = Announcement::query()
            ->whereDate("announcement_date", "<=", $todayDate)
            ->whereDate("end_date", ">=", $todayDate)
            ->where(function ($query) use ($employee) {
                $query->whereJsonContains('departments_id', (string) $employee->department_id)
                    ->orWhereJsonContains('position_id', (string) $employee->designation_id)
                    ->orWhereJsonContains('station_id', (string) $employee->airport_id);
            })
            ->latest()
            ->get();


        return view("pages.apps.announcement.dashboard", compact("announcements"));
    }

    public function AnnouncementDetail(string $id)
    {

        $id = Crypt::decrypt($id);

        $announcement =  Announcement::with('attachments')->find($id);

        if (empty($announcement)) {
            return redirect()->back();
        }


        return view("pages.apps.announcement.detail", compact("announcement"));
    }
}
