<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Request;
use App\Models\Comment;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $comments = Comment::latest()->paginate(5);

        return view('admin.comments.index', compact('comments'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // ------------------------------------
        // 1. Validate request
        // ------------------------------------
        $validator = Validator::make($request->all(), [
            'subject_code' => 'required|exists:subjects,id',
            'chapter_code' => 'required|exists:chapters,id',
            'comments'     => 'required|string',
            'author'       => 'required|string',
            'email'        => 'required|email',
        ]);

        // ------------------------------------
        // 2. If validation fails → redirect back
        // ------------------------------------
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ------------------------------------
        // 3. Store comment
        // ------------------------------------
        Comment::create([
            'subject_code' => $request->subject_code,
            'chapter_code' => $request->chapter_code,
            'comments'     => $request->comments,
            'author'       => $request->author,
            'email'        => $request->email,
        ]);

        // ------------------------------------
        // 4. Flash success message
        // ------------------------------------
        session()->flash('success', 'Comment added successfully, will be published soon.');

        // ------------------------------------
        // 5. Fetch required data for view
        // ------------------------------------
        $subject = Subject::find($request->subject_code);
        $chapter = Chapter::find($request->chapter_code);

        $questions = Question::where('subject_code', $request->subject_code)
            ->where('chapter_code', $request->chapter_code)
            ->paginate(5);

        // ------------------------------------
        // 6. Return view
        // ------------------------------------
        return view('admin.questions.list', compact('questions'))
            ->with('subject', $subject)
            ->with('chapter', $chapter)
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $comment = Comment::find($id);
        return view('admin.comments.edit')->with('comment', $comment);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $comment = Comment::find($id);

        $comment->reply = $request->reply;
        $comment->publish = $request->publish;
        $comment->save();

        session()->flash('success', 'Reply to comment updated successfully.');

        return redirect()->route('comments.index')
            ->with('success', 'Reply to comment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $comment = Comment::find($id);
        $comment->delete();

        session()->flash('success', 'Comment deleted successfully.');

        return redirect()->route('comments.index')
            ->with('success', 'Comment deleted successfully.');
    }
}
