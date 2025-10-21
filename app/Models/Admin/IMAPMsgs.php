<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IMAPMsgs extends Model
{
    use HasFactory;
    protected $table = "imap_msgs";
    protected $fillable = [
        'merge_message_id','message_type', 'message_no', 'message', 'subject', 'source', 'attachment', 'received_datetime',
        'is_manual', 'created_at','is_pending'
    ];
    const message_types = [
        'RQM', 'L O A D S H E E T','LOADSHEET FINAL', 'CAL', 'PDM', 'MVT', 'MVA', 'CPM', 'LDM', 'ADL', 'PSM', 'PTM', 'CGO', 'SSM',
        'RFI', 'PRL', 'PML', 'TPM' , 'PNL', 'FLT', 'PNL', 'PAL', 'TPM', 'ASM', 'ACH', 'LIR',
        'LDS', 'UCM', 'OTHS', 'SOD', 'DES', 'FLS', 'ARCID', 'ACDM', 'SAM', 'SRM', 'ACTION FILE', 'TVG', 'FOH', 'SLS',
        'COR', 'NOTIFICATION TO CAPTAIN', 'LOADING INSTRUCTION','CRF', 'DIV'
    ];

    static function getMsgType($message) {
        $matchedType = null;
        $message     = trim($message);
        foreach (self::message_types as $type) {
            if (preg_match('/\b' . preg_quote($type, '/') . '\b/', $message)) {
                $matchedType = $type;
                if($type === 'L O A D S H E E T' || $type === 'LOADSHEET FINAL') {
                    $matchedType = 'LDS';
                }elseif($type === 'NOTIFICATION TO CAPTAIN'){
                    $matchedType = 'NOTOC';
                }elseif($type === 'LOADING INSTRUCTION'){
                    $matchedType = 'LIR';
                }elseif($type === 'ARCID'){
                    $matchedType = 'ACDM';
                }
                break;
            }
        }
        return $matchedType ?? "N/A";
    }
}
