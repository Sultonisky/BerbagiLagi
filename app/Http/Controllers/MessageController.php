<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola pesan/feedback dari pengguna
 * Berisi fitur: lihat, tambah, edit, hapus pesan
 */
class MessageController extends Controller
{
    /**
     * Tampilkan semua data pesan/feedback
     * Display a listing of the resource
     */
    public function index()
    {
        $messages = Message::with('user')->latest()->get(); // Ambil semua pesan dengan relasi user, urut terbaru
        return view('backend.messages.index', compact('messages'));
    }

    /**
     * Tampilkan form tambah pesan
     * Show the form for creating a new resource
     */
    public function create()
    {
        return view('backend.messages.create');
    }

    /**
     * Simpan data pesan baru ke database
     * Store a newly created resource in storage
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:255',
            'messages' => 'required|max:255|string',
        ]);

        // Tambahkan ID pengirim (user yang sedang login)
        $validatedData['sender_id'] = auth()->id();

        // Simpan pesan ke database
        Message::create($validatedData);
        return redirect()->route('messages.index')->with('success', 'Data Saved Successfully');
    }

    /**
     * Tampilkan detail pesan
     * Display the specified resource
     */
    public function show(Message $message)
    {
        return view('backend.messages.show', compact('message'));
    }

    /**
     * Tampilkan form edit pesan
     * Show the form for editing the specified resource
     */
    public function edit(Message $message)
    {
        $users = User::all(); // Ambil semua user untuk dropdown
        return view('backend.messages.edit', compact('message', 'users'));
    }

    /**
     * Update data pesan di database
     * Update the specified resource in storage
     */
    public function update(Request $request, Message $message)
    {
        // Validasi input dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'messages' => 'required|string',
        ]);

        // Update data pesan
        $message->update($request->all());

        return redirect()->route('messages.index')->with('success', 'Message updated successfully.');
    }

    /**
     * Hapus data pesan dari database
     * Remove the specified resource from storage
     */
    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('messages.index')->with('success', 'Message deleted successfully.');
    }
}
