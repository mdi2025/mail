<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\EmailTemplateStoreRequest;
use App\Http\Requests\Api\EmailTemplateUpdateRequest;
use App\Http\Resources\EmailTemplateResource;
use App\Http\Traits\ApiResponseTrait;
use App\Models\EmailTemplate;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class EmailTemplateController extends Controller
{
    use ApiResponseTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $templates = EmailTemplate::where('user_id', auth()->id())->latest()->get();
        return $this->successResponse(EmailTemplateResource::collection($templates), 'Templates retrieved successfully.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmailTemplateStoreRequest $request): JsonResponse
    {
        $template = EmailTemplate::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'subject' => $request->subject,
            'body' => $request->body,
        ]);

        return $this->successResponse(new EmailTemplateResource($template), 'Template created successfully.', 210);
    }

    /**
     * Display the specified resource.
     */
    public function show(EmailTemplate $template): JsonResponse
    {
        Gate::authorize('view', $template);

        return $this->successResponse(new EmailTemplateResource($template), 'Template retrieved successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmailTemplateUpdateRequest $request, EmailTemplate $template): JsonResponse
    {
        Gate::authorize('update', $template);

        $template->update([
            'title' => $request->title,
            'subject' => $request->subject,
            'body' => $request->body,
        ]);

        return $this->successResponse(new EmailTemplateResource($template), 'Template updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailTemplate $template): JsonResponse
    {
        Gate::authorize('delete', $template);

        $template->delete();

        return $this->successResponse(null, 'Template deleted successfully.');
    }
}
