<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactForm;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ContactFormController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $data = ContactForm::search(function () {
            return ContactForm::latest('id')->paginate();
        }, 'contact_forms');

        return view('admin.contact_forms.index')->with($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.contact_forms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $contactForm = ContactForm::create($validated);

        \Alert::success('Contact form created successfully!');
        return redirect()->route('admin.contact_forms.show', $contactForm);
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function show(ContactForm $contact_form)
    {
        return view('admin.contact_forms.show')->with(compact('contact_form'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ContactForm $contact_form): View
    {
        return view('admin.contact_forms.edit', compact('contact_form'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ContactForm $contact_form): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
            'status' => 'nullable|string|max:50',
        ]);

        $contact_form->update($validated);

        \Alert::success('Contact form updated successfully!');
        return redirect()->route('admin.contact_forms.show', $contact_form);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy(ContactForm $contact_form)
    {
        $deleted = $contact_form->delete();

        \Alert::crud($deleted, \Alert::Deleted, 'contact form');

        return to_route('admin.contact_forms.index');
    }
}
