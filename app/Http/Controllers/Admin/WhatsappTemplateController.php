<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappTemplate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WhatsappTemplateController extends Controller
{
    public function index()
    {
        $templates = WhatsappTemplate::latest()->paginate(10);

        return view('admin.whatsapp_templates.index', compact('templates'));
    }

    public function create()
    {
        return view('admin.whatsapp_templates.form', [
            'template' => new WhatsappTemplate(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'event_key' => ['required', 'string', 'max:80', 'unique:whatsapp_templates,event_key'],
            'message_body' => ['required', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        WhatsappTemplate::create([
            'name' => $validated['name'],
            'event_key' => $validated['event_key'],
            'message_body' => $validated['message_body'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.whatsapp-templates.index')
            ->with('success', 'Template WhatsApp berhasil ditambahkan.');
    }

    public function edit(WhatsappTemplate $whatsappTemplate)
    {
        return view('admin.whatsapp_templates.form', [
            'template' => $whatsappTemplate,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, WhatsappTemplate $whatsappTemplate)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'event_key' => [
                'required',
                'string',
                'max:80',
                Rule::unique('whatsapp_templates', 'event_key')->ignore($whatsappTemplate->id),
            ],
            'message_body' => ['required', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $whatsappTemplate->update([
            'name' => $validated['name'],
            'event_key' => $validated['event_key'],
            'message_body' => $validated['message_body'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.whatsapp-templates.index')
            ->with('success', 'Template WhatsApp berhasil diperbarui.');
    }

    public function destroy(WhatsappTemplate $whatsappTemplate)
    {
        $whatsappTemplate->delete();

        return redirect()
            ->route('admin.whatsapp-templates.index')
            ->with('success', 'Template WhatsApp berhasil dihapus.');
    }
}

