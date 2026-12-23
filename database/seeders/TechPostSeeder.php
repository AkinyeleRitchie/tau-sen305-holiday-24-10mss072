<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TechPostSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::orderBy('id')->take(5)->get();

        foreach (['Web Development', 'Programming', 'Tools', 'Career', 'Databases'] as $i => $name) {
            $categories[$i]->update(['name' => $name, 'slug' => Str::slug($name)]);
        }

        $posts = [
            [0, 'Why your CSS is not updating', 'Stylesheet problems often look mysterious, yet most come down to caching or specificity. Before rewriting working code, confirm that the browser is actually receiving your latest changes.

Start with a hard refresh and clear any server-side view cache. Then inspect the element and check which declaration is applied and which is struck through.

When a more specific selector is overriding yours, resist reaching for !important. Simplify the competing rule instead, so the next change does not become a second battle.'],
            [1, 'Naming variables so future you understands', 'Clear names are one of the cheapest forms of documentation. A variable called data tells a reader nothing, while publishedPosts states both the content and the condition it satisfies.

Favour names that describe intent over names that describe type. Booleans read well as questions, such as isPublished or hasComments, and functions read well as actions.

Consistency matters as much as cleverness. Once a team settles on a convention, following it everywhere reduces the effort needed to review and maintain the code.'],
            [2, 'Getting comfortable with the terminal', 'The terminal can seem intimidating, but a small set of commands covers most daily work. Navigating directories, listing files and reading output are the essential foundation.

Learn to use command history and tab completion early. Both reduce typing errors, particularly with long file paths.

Read a command fully before running it, especially one that deletes or overwrites. Understanding what each option does is what turns copying instructions into real skill.'],
            [3, 'Your first portfolio does not need to be perfect', 'A portfolio demonstrates that you can finish work, not merely start it. One complete and well-explained application carries more weight than several abandoned experiments.

Choose a focused problem, define the essential features and deliver them before adding extras. Deploy it if you can, so that others can try it.

Include a concise README covering purpose, setup steps and the decisions you made. Reviewers value the reasoning behind a project as much as the result.'],
            [4, 'Foreign keys are your friends', 'Foreign keys let the database enforce the relationships your application depends on. Without them, records can quietly point at rows that no longer exist.

Decide what should happen on deletion while designing the schema. Cascading suits comments that belong to a post, while other relationships may be better restricted.

Application checks remain useful for friendly error messages, but the constraint is your final safeguard when a bug or manual query slips past them.'],
            [0, 'What happens when you visit a web page', 'Loading a page begins with resolving a domain name to an address. The browser then opens a connection, sends a request and waits for the server to respond.

The response carries a status code, headers and usually a body. The browser uses these to render the page and to fetch styles, scripts and images.

Understanding this sequence makes troubleshooting methodical. You can establish whether a fault lies in the network, the server or the page itself.'],
            [1, 'Functions should do one thing', 'A function with a single responsibility is easier to name, test and reuse. Long functions that mix validation, storage and formatting tend to conceal defects.

Extract each distinct step into a well-named method. The main function should then read like a summary of the process.

Avoid splitting code so finely that readers must jump constantly between files. The aim is clarity, and sensible boundaries are what provide it.'],
            [2, 'Git branches without the fear', 'Branches give you an isolated space to develop a change while the main line stays stable. They are inexpensive to create and safe to discard.

Keep each branch focused and short-lived. Merging small changes frequently produces fewer conflicts and makes review considerably easier.

Before merging, pull the latest work and run your tests. A clean history with descriptive commit messages will help anyone investigating a problem later.'],
            [3, 'Asking better technical questions', 'A good technical question helps others help you. State what you intended, what actually happened and the steps needed to reproduce it.

Include the exact error message, relevant code and versions, but remove passwords and keys. Mention what you have already attempted.

Preparing this information often exposes the cause before you send anything. Even when it does not, you will receive a faster and more accurate answer.'],
            [4, 'Why seeders save so much time', 'Seeders populate a database with predictable records, giving every developer a useful starting point without manual data entry.

Combine them with factories to generate volume, and add a few fixed records for scenarios you test often, such as a known login.

Keep seed data clearly separate from production data. Resetting a development database should be routine, but running that reset against real records would be serious.'],
            [0, 'Forms need helpful errors', 'Forms are where users most often meet friction. A message that only says the input is invalid leaves them guessing.

Place each error beside its field and explain how to correct it. Preserve everything already entered, apart from sensitive values such as passwords.

Validate on the server even when the browser checks too. Client-side validation improves convenience, but it can be bypassed.'],
            [1, 'Rubber duck debugging actually works', 'Explaining a problem aloud forces you to slow down and state your assumptions. That is why describing code to an inanimate object can reveal a fault.

Walk through the program in execution order. Say what each line should do, then verify what it really does with a log or debugger.

The defect frequently sits where your explanation becomes vague. Treat that uncertainty as the place to investigate first.'],
            [2, 'Editor shortcuts worth learning', 'Editor shortcuts reduce small interruptions that break concentration. Searching a whole project or renaming a symbol safely can save considerable time.

Introduce a few at a time, beginning with the actions you repeat most often. Practised shortcuts soon become automatic.

Explore the built-in source control and terminal panels as well. Keeping these tools in one window makes it easier to review changes before committing them.'],
            [3, 'Surviving group projects', 'Group projects succeed when responsibilities and expectations are explicit. Agree early on ownership, deadlines and how changes will be reviewed.

Define shared interfaces, such as routes and database fields, before people build against them. This prevents costly rework later.

Hold brief, regular check-ins and record decisions. Raising a delay early gives the team time to adjust without a last-minute crisis.'],
            [4, 'Backups before big changes', 'Destructive database commands are convenient during development and dangerous elsewhere. Always confirm which environment and database you are connected to.

Create a backup before migrations that remove or transform data, and test that the backup can actually be restored.

Store copies separately from the machine they protect. A backup that disappears with the original offers little reassurance.'],
            [0, 'Passwords must never be stored as plain text', 'Passwords should be stored only as strong, salted hashes produced by an established library. Writing your own scheme invites subtle weaknesses.

Protect the login route with rate limiting and use encrypted connections in production. Regenerate the session after authentication.

Error messages should not reveal whether an account exists on the login screen. Small decisions like this make attacks noticeably harder.'],
            [1, 'Reading documentation without getting lost', 'Official documentation is usually the most reliable reference, but reading it from beginning to end is rarely necessary.

Find the section closest to your task and run the smallest example. Then adapt it one change at a time, so failures are easy to trace.

Confirm that the page matches your installed version. Many confusing errors come from following instructions written for an older release.'],
            [2, 'Testing your API with Postman', 'A request client such as Postman lets you verify an API before any interface exists. You can control methods, headers and bodies precisely.

Test failures as deliberately as successes. Missing tokens, invalid input and attempts to edit another user\'s record should return appropriate status codes.

Organise requests into a collection and use variables for the base address and token. This makes testing repeatable and easy to share.'],
            [3, 'Beating deadline panic', 'Deadline pressure is easier to manage when the work is visible. Separate required features from optional improvements and estimate each one.

Build a complete, simple version of the requirements first. Test and commit as you go, rather than leaving verification to the final evening.

Protect time for documentation and submission, which often take longer than expected. Rest also matters, since tired developers introduce more mistakes.'],
            [4, 'Pagination keeps pages fast', 'Retrieving every record at once may seem harmless with a small dataset, but response times and memory use grow with the table.

Pagination limits each request to a manageable portion. Order results consistently so that items do not unexpectedly move between pages.

Preserve search and filter values in page links. Add indexes for frequently filtered columns, then measure performance rather than relying on guesswork.'],
        ];

        // IDs 1 to 20 are the seeded posts, so posts you wrote are left alone
        foreach (Post::where('id', '<=', 20)->orderBy('id')->get() as $post) {
            [$category, $title, $body] = $posts[$post->id - 1];

            $post->update([
                'category_id' => $categories[$category]->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'body' => $body,
            ]);
        }

        $comments = [
            ['This saved me an hour today.', 'The inspector tip is underrated.', 'I was guilty of using !important everywhere.'],
            ['The boolean naming advice is very practical.', 'My old projects are full of variables called temp.', 'Consistency is the hard part in group work.'],
            ['Tab completion changed everything for me.', 'Good reminder to read before pasting.', 'PowerShell took me a while, but it is worth it.'],
            ['I needed to hear that finishing matters.', 'Writing the README first helps me stay focused.', 'Any suggestions for a first project?'],
            ['Cascade delete caught me out once.', 'Clear explanation of why both checks matter.', 'Designing the schema first really does help.'],
            ['Status codes make much more sense now.', 'Great overview for beginners.', 'The network tab shows all of this nicely.'],
            ['The warning about over-splitting is fair.', 'Testing got easier once I did this.', 'My controllers need this treatment.'],
            ['Short-lived branches solved our merge headaches.', 'I used to be scared of merging.', 'Descriptive messages really do matter.'],
            ['I often solve it while writing the question.', 'Important point about removing keys.', 'Saving this as a checklist.'],
            ['A known test login is so convenient.', 'Realistic data makes the design easier to judge.', 'Factories took me a while to understand.'],
            ['Server-side validation is non-negotiable.', 'Losing typed text is the worst.', 'Inline errors look much cleaner.'],
            ['I talk to my water bottle, and it works.', 'Verifying assumptions is the key lesson.', 'Better than staring at the screen.'],
            ['The source control panel is very helpful.', 'Project-wide search is my favourite.', 'Starting with three is sensible advice.'],
            ['Agreeing on database fields early is essential.', 'Communication is half the project.', 'We learned this the hard way.'],
            ['Testing the restore is something people skip.', 'I once wiped the wrong database.', 'Very timely reminder.'],
            ['Using the framework tools is the right call.', 'Rate limiting is easy to forget.', 'Nice security basics.'],
            ['Version mismatches have caught me many times.', 'Small examples first is good advice.', 'The docs are better than random videos.'],
            ['Testing the failure cases is important.', 'Variables for tokens save so much time.', 'Collections make submission easier too.'],
            ['Documentation always takes longer than I think.', 'Required features first, every time.', 'I needed this before exam week.'],
            ['Keeping filters between pages is a nice detail.', 'Indexes made a big difference for me.', 'Simple and well explained.'],
        ];
        $general = ['Very well explained, thank you.', 'I will try this on my current project.', 'Looking forward to more posts like this.', 'This is useful for students.', 'Bookmarked for later.'];
        $seen = [];

        // IDs 1 to 50 are the seeded comments
        foreach (Comment::where('id', '<=', 50)->where('post_id', '<=', 20)->orderBy('id')->get() as $comment) {
            $n = $seen[$comment->post_id] ?? 0;
            $seen[$comment->post_id] = $n + 1;

            $comment->update([
                'body' => $comments[$comment->post_id - 1][$n] ?? $general[$comment->id % 5],
            ]);
        }
    }
}
