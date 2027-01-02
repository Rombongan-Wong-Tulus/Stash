<?php

namespace App\Http\Controllers;

use App\Enums\ChangeAction;
use App\Enums\ChangeStatus;
use App\Models\ChangeRequest;
use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ChangeRequestController extends Controller
{
    public function store(Request $request, Item $item): JsonResponse
    {
        Gate::authorize('requestChange', $item);
        $data = $request->validate(['action'=>['required', 'string', 'in:UPDATE,STATUS_CHANGE,DELETE'], 'payload'=>['nullable','array'], 'reason'=>['required','string','max:1000']]);
        $change = ChangeRequest::create(['division_id'=>$item->division_id,'item_id'=>$item->id,'requested_by'=>$request->user()->id,'action'=>$data['action'],'payload_json'=>['payload'=>$data['payload'] ?? [], 'reason'=>$data['reason']]]);
        return response()->json($change, 201);
    }
    public function index(Request $request): JsonResponse { Gate::authorize('viewAny', ChangeRequest::class); $q=ChangeRequest::with(['item','requester','reviewer'])->latest(); if(!$request->user()->isSuperAdmin())$q->where('division_id',$request->user()->division_id); return response()->json($q->paginate(15)); }
    public function approve(Request $request, ChangeRequest $changeRequest): JsonResponse { Gate::authorize('approve',$changeRequest); return $this->review($request,$changeRequest,ChangeStatus::Approved); }
    public function reject(Request $request, ChangeRequest $changeRequest): JsonResponse { Gate::authorize('reject',$changeRequest); return $this->review($request,$changeRequest,ChangeStatus::Rejected); }
    public function cancel(Request $request, ChangeRequest $changeRequest): JsonResponse { Gate::authorize('cancel',$changeRequest); $changeRequest->update(['status'=>ChangeStatus::Cancelled->value]); return response()->json($changeRequest->fresh()); }
    private function review(Request $request, ChangeRequest $change, ChangeStatus $status): JsonResponse
    { $note=$request->validate(['review_note'=>'nullable|string|max:1000'])['review_note']??null; DB::transaction(function()use($request,$change,$status,$note){$change->update(['status'=>$status->value,'reviewed_by'=>$request->user()->id,'reviewed_at'=>now(),'review_note'=>$note]); if($status===ChangeStatus::Approved){$item=$change->item; $payload=$change->payload_json['payload']??[]; if($change->action===ChangeAction::Update)$item->update(array_intersect_key($payload,array_flip(['name','category_id','quantity','location','description','image_url','is_public']))); elseif($change->action===ChangeAction::StatusChange){$item->status=$payload['status']??$item->status;$item->save();} elseif($change->action===ChangeAction::Delete)$item->delete();}}); return response()->json($change->fresh(['item','reviewer'])); }
}
