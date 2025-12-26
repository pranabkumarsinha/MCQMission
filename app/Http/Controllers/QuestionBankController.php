<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Comment;
use App\Models\Question;
use App\Models\Setup;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class QuestionBankController extends Controller
{
    /**
     * Display a listing of questions.
     */
    public function index()
    {
        $questions = Auth::user()->name === 'Admin'
            ? Question::latest()->paginate(5)
            : Question::where('user_id', Auth::id())->latest()->paginate(5);

        return view('admin.questions.index', compact('questions'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show form to create a new question.
     */
    public function create()
    {
        $subjects = Subject::all();
        $chapters = Chapter::all();

        return view('admin.questions.create')
            ->with('subjects', $subjects)
            ->with('chapters', $chapters)
            ->with('subject_code', "")
            ->with('chapter_code', "")
            ->with('chapter_description', "");
    }

    /**
     * Store a newly created question.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required',
            'option1' => 'required',
            'option2' => 'required',
            'option3' => 'required',
            'option4' => 'required',
            'answer' => 'required|numeric|min:1|max:4',
            'subject_code' => 'required',
            'chapter_code' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $question = new Question();
        $question->question = $request->question;
        $question->option1 = $request->option1;
        $question->option2 = $request->option2;
        $question->option3 = $request->option3;
        $question->option4 = $request->option4;
        $question->solution = $request->solution;
        $question->answer = $request->answer;
        $question->subject_code = $request->subject_code;
        $question->chapter_code = $request->chapter_code;
        $question->user_id = Auth::id();
        $question->save();

        $subjects = Subject::all();
        $chapter = Chapter::find($question->chapter_code);

        session()->flash('success', 'Question created successfully.');

        return view('admin.questions.create')
            ->with('subjects', $subjects)
            ->with('subject_code', $request->subject_code)
            ->with('chapter_code', $request->chapter_code)
            ->with('chapter_description', $chapter?->chapter_description)
            ->with('success', 'Question created successfully.');
    }

    /**
     * Redirect to questions list based on subject and chapter.
     */
    public function show(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject_code' => 'required',
            'chapter_code' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        return redirect(route('questions.list', [
            'subject_code' => $request->subject_code,
            'chapter_code' => $request->chapter_code,
        ]));
    }

    /**
     * List questions for a specific subject and chapter.
     */
    public function list($subject_code, $chapter_code)
    {
        $subject = Subject::find($subject_code);
        $chapter = Chapter::find($chapter_code);

        $comments = Comment::where('subject_code', $subject_code)
            ->where('chapter_code', $chapter_code)
            ->where('publish', 1)
            ->get();

        $questions = Question::where('subject_code', $subject_code)
            ->where('chapter_code', $chapter_code)
            ->paginate(5);

        $parameter = Setup::first();

        return view('admin.questions.list', compact('questions'))
            ->with('subject', $subject)
            ->with('chapter', $chapter)
            ->with('i', (request()->input('page', 1) - 1) * 5)
            ->with('comments', $comments)
            ->with('parameter', $parameter);
    }

    /**
     * Show form to edit a question.
     */
    public function edit($id)
    {
        $question = Question::find($id);
        $subjects = Subject::all();
        $chapters = Chapter::all();

        return view('admin.questions.edit', compact('question', 'subjects', 'chapters'));
    }

    /**
     * Update a question.
     */
    public function update(Request $request, $id)
    {
        $question = Question::find($id);

        $validator = Validator::make($request->all(), [
            'question' => 'required',
            'option1' => 'required',
            'option2' => 'required',
            'option3' => 'required',
            'option4' => 'required',
            'answer' => 'required|numeric|min:1|max:4',
            'subject_code' => 'required',
            'chapter_code' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $question->update([
            'question' => $request->question,
            'option1' => $request->option1,
            'option2' => $request->option2,
            'option3' => $request->option3,
            'option4' => $request->option4,
            'solution' => $request->solution,
            'answer' => $request->answer,
            'subject_code' => $request->subject_code,
            'chapter_code' => $request->chapter_code,
            'user_id' => Auth::id(),
        ]);

        session()->flash('success', 'Question updated successfully.');
        return redirect()->route('questions.index')->with('success', 'Question updated successfully.');
    }

    /**
     * Delete a question.
     */
    public function destroy($id)
    {
        $question = Question::find($id);
        $question?->delete();

        session()->flash('success', 'Question deleted successfully.');
        return redirect()->route('questions.index')->with('success', 'Question deleted successfully.');
    }

    /**
     * Show tag interface form.
     */
    public function tagInterface()
    {
        $subjects = Subject::all();
        return view('admin.questions.tagInterface', compact('subjects'));
    }

    /**
     * Redirect to tag interface with validation.
     */
    public function tagQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject_code' => 'required',
            'chapter_code' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        return redirect(route('questions.indexTagInterface', [
            'subject_code' => $request->subject_code,
            'chapter_code' => $request->chapter_code,
        ]));
    }

    /**
     * Index for tag interface.
     */
    public function indexTagInterface($subject_code = null, $chapter_code = null, $search = null)
    {
        $query = Question::query()->where('subject_code', $subject_code)
                                  ->where('chapter_code', $chapter_code);

        if ($search) {
            $query->where('question', 'LIKE', '%' . $search . '%');
        }

        $questions = $query->paginate(5);

        return view('admin.questions.indexTagInterface', compact('questions', 'search'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Update a question's tag via AJAX.
     */
    public function updateQuestionTag(Request $request)
    {
        $question = Question::find($request->id);
        if (!$question) {
            return response()->json(['error' => 'Question not found.'], 404);
        }

        $question->tag = $request->option == 1 ? 1 : 0;
        $question->save();

        $message = $request->option == 1 ? 'Tagged successfully' : 'Untagged successfully';
        return response()->json(['ok' => $message]);
    }

    /**
     * Search questions.
     */
    public function search(Request $request)
    {
        return redirect(route('questions.indexTagInterface', [
            'subject_code' => $request->subject_code,
            'chapter_code' => $request->chapter_code,
            'search' => $request->search,
        ]));
    }

    /**
     * Get chapters by subject for AJAX.
     */
    public function getChapters(Request $request)
    {
        $chapters = DB::table("chapters")
            ->select('id', 'chapter_description')
            ->where("subject_code", $request->subject_code)
            ->get();

        return response()->json(['chapters' => $chapters]);
    }

    /**
     * Save a comment/blog.
     */
    public function saveBlog(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject_code' => 'required',
            'chapter_code' => 'required',
            'comments' => 'required',
            'author' => 'required',
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->toArray(),
            ]);
        }

        Comment::create([
            'subject_code' => $request->subject_code,
            'chapter_code' => $request->chapter_code,
            'comments' => $request->comments,
            'author' => $request->author,
            'email' => $request->email,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment saved. Will be published soon.',
        ]);
    }

    /**
     * Tag all questions in a subject/chapter.
     */
    public function tag(Request $request)
    {
        DB::table('questions')
            ->where('subject_code', $request->subject)
            ->where('chapter_code', $request->chapter)
            ->update(['tag' => 1]);
    }

    /**
     * Untag all questions in a subject/chapter.
     */
    public function untag(Request $request)
    {
        DB::table('questions')
            ->where('subject_code', $request->subject)
            ->where('chapter_code', $request->chapter)
            ->update(['tag' => 0]);
    }
}
