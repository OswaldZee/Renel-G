<?php

namespace App\Http\Controllers;

use App\Models\FocusArea;
use App\Models\ImpactStatistic;
use App\Models\Partner;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicSiteController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'focusAreas' => FocusArea::where('is_published', true)->orderBy('sort_order')->get(),
            'projects' => Project::published()->with('category')->where('is_featured', true)->latest('published_at')->take(3)->get(),
            'statistics' => ImpactStatistic::where('is_published', true)->orderBy('sort_order')->get(),
            'stories' => Post::published()->with(['category', 'author'])->latest('published_at')->take(3)->get(),
            'partners' => Partner::where('is_published', true)->orderBy('sort_order')->get(),
            'testimonials' => Testimonial::where('is_published', true)->orderBy('id')->take(2)->get(),
            'causes' => $this->causeCards(),
        ]);
    }

    public function about()
    {
        return view('pages.about', ['team' => TeamMember::where('is_published', true)->orderBy('sort_order')->get()]);
    }

    public function team()
    {
        $team = TeamMember::where('is_published', true)->orderBy('sort_order')->get();

        return view('pages.team', [
            'board' => $team->filter(fn (TeamMember $member) => str_contains(strtolower($member->role), 'board'))->values(),
            'staff' => $team->reject(fn (TeamMember $member) => str_contains(strtolower($member->role), 'board'))->values(),
        ]);
    }

    public function focusAreas()
    {
        return view('pages.focus-areas', ['focusAreas' => FocusArea::where('is_published', true)->orderBy('sort_order')->get()]);
    }

    public function focusArea(FocusArea $focusArea)
    {
        abort_unless($focusArea->is_published, 404);
        return view('pages.focus-area', compact('focusArea'));
    }

    public function work()
    {
        $archives = $this->workArchiveDefinitions();
        $workCategories = [
            ['title' => 'Health', 'slug' => 'health'],
            ['title' => 'Gender Mainstreaming and Social Inclusion', 'slug' => 'gender-mainstreaming-and-social-inclusion'],
            ['title' => 'Education', 'slug' => 'education'],
            ['title' => 'Climate Change', 'slug' => 'environment'],
        ];
        $workCategoryTitles = array_column($workCategories, 'title', 'slug');

        return view('pages.work', [
            'focusAreas' => FocusArea::where('is_published', true)->orderBy('sort_order')->get(),
            'workCategories' => $workCategories,
            'workCategoryTitles' => $workCategoryTitles,
            'stories' => $this->workStories($archives),
        ]);
    }

    public function workArchive(string $area)
    {
        $archives = $this->workArchiveDefinitions();
        abort_unless(isset($archives[$area]), 404);

        $archive = $archives[$area];
        $stories = $this->workStories($archives)->where('work_area_slug', $area)->values();
        $subheadingTitles = array_column($archive['subheadings'], 'title', 'slug');

        return view('pages.work-archive', compact('archive', 'stories', 'subheadingTitles'));
    }

    private function workArchiveDefinitions(): array
    {
        return [
            'health' => [
                'category_slug' => 'health',
                'title' => 'Health',
                'description' => 'Work on sexual and reproductive health rights, HIV, and water, sanitation and hygiene.',
                'default_subheading' => 'other-health-activities',
                'subheadings' => [
                    ['slug' => 'type-1-diabetes', 'title' => 'Type 1 Diabetes (with Panorama Global’s T1D Community Fund)', 'matches' => ['diabetes']],
                    ['slug' => 'covid-19-response', 'title' => 'COVID-19 Response', 'matches' => ['covid']],
                    ['slug' => 'other-health-activities', 'title' => 'Other health activities', 'matches' => ['nhis-renewals', 'nurses-association', 'world-health-day']],
                ],
            ],
            'education' => [
                'category_slug' => 'education',
                'title' => 'Education',
                'description' => 'Stories about inclusive education, girls’ learning, and opportunity through skills.',
                'default_subheading' => 'other-education-related-activities',
                'subheadings' => [
                    ['slug' => 'education-activities-and-advocacy', 'title' => 'Education activities and advocacy', 'matches' => [
                        'international-day-of-education', 'world-childrens-day-celebration', 'rotary-club-engagement',
                        'strengthening-partnerships-for-inclusive-quality-education', 'fostering-lasting-peace-insights-from-the-international-day-of-education',
                    ]],
                    ['slug' => 'other-education-related-activities', 'title' => 'Other education-related activities', 'matches' => [
                        'sensitization-in-ekumpoanu',
                    ]],
                ],
            ],
            'gender-mainstreaming-and-social-inclusion' => [
                'category_slug' => 'gender-mainstreaming-social-inclusion',
                'title' => 'Gender Mainstreaming and Social Inclusion',
                'description' => 'Updates on gender equality, women and girls’ leadership, protection, and youth participation.',
                'default_subheading' => 'other-gender-youth-empowerment-and-social-inclusion-activities',
                'subheadings' => [
                    ['slug' => 'let-girls-be-girls-project', 'title' => 'Let Girls Be Girls Project (with Mundo Cooperante)', 'matches' => ['let-girls-be-girls']],
                    ['slug' => 'gender-rights-and-empowerment-project', 'title' => 'Gender Rights and Empowerment Project (G-REP) (with Songtaba and the UN Trust Fund)', 'matches' => [
                        'gender-rights-and-empowerment-project', 'grep', 'intimate-partner-violence', 'survivor-centered-care', 'gbv-response', 'community-resilience-team',
                        'community-entry-exercise', 'community-durbar', 'inception-meeting-for-the-intimate-partner-violence',
                        'community-sensitization-on-ipv', 'alorkpem-community-resilience', 'ekumpoanu-community-resilience',
                    ]],
                    ['slug' => 'lepip-power-her-potential', 'title' => 'LEPIP / Power Her Potential Programme', 'matches' => ['lepip']],
                    ['slug' => 'agriempower-project', 'title' => 'AgriEmpower Project', 'matches' => ['agriempower', 'economic-empowerment-for-women']],
                    ['slug' => 'au-eu-youth-voices-lab-youth-advocacy', 'title' => 'AU-EU Youth Voices Lab / Youth Advocacy', 'matches' => ['youth-voices', 'ecowas-youth']],
                    ['slug' => 'generation-equality-programme', 'title' => 'Generation Equality Programme', 'matches' => ['generation-equality']],
                    ['slug' => 'renel-smile-project', 'title' => 'Renel Smile Project', 'matches' => ['smile-project']],
                    ['slug' => 'nursing-opportunity-project', 'title' => 'Nursing Opportunity Project', 'matches' => ['nursing-opportunity']],
                    ['slug' => 'menstrual-hygiene-renel-pad-bank', 'title' => 'Menstrual Hygiene / Renel Pad Bank', 'matches' => ['menstrual-hygiene', 'pad-bank']],
                    ['slug' => 'girls-reintegration-tvet-skills-empowerment', 'title' => 'Girls’ Reintegration, TVET and Skills Empowerment', 'matches' => ['technical-and-vocational-education', 'sherifa-adams']],
                    ['slug' => 'other-gender-youth-empowerment-and-social-inclusion-activities', 'title' => 'Other gender, youth empowerment and social inclusion activities', 'matches' => [
                        'csos-national-forum-engagement', 'international-disability-day', 'jeremia-attaochu-visits-dorothy-tsekpor',
                        'renel-ghana-foundation-and-gnecc-visit-vakpo-shs', 'renel-ghana-foundation-and-gnecc-empower-girls',
                        'women-led-farmers', 'srhr-sensitization',
                    ]],
                ],
            ],
            'environment' => [
                'category_slug' => 'environment',
                'title' => 'Climate Change, Environmental Protection and Disaster Management',
                'description' => 'Community action for environmental protection, conservation, and resilience.',
                'default_subheading' => 'climate-and-environmental-sustainability-activities',
                'subheadings' => [
                    ['slug' => 'climate-and-environmental-sustainability-activities', 'title' => 'Climate and environmental sustainability activities', 'matches' => []],
                    ['slug' => 'other-climate-related-activities', 'title' => 'Other climate-related activities', 'matches' => ['africa-union-day']],
                ],
            ],
        ];
    }

    private function workStories(array $archives)
    {
        $categorySlugs = array_merge(
            array_column($archives, 'category_slug'),
            ['news']
        );

        return Post::published()
            ->with(['category', 'author'])
            ->whereHas('category', fn ($query) => $query->whereIn('slug', $categorySlugs))
            ->latest('published_at')
            ->get()
            ->map(function (Post $story) use ($archives) {
                $classification = $this->classifyWorkStory($story, $archives);
                if ($classification === null) {
                    return null;
                }

                $story->setAttribute('work_area_slug', $classification['area']);
                $story->setAttribute('work_subheading_slug', $classification['subheading']);

                return $story;
            })
            ->filter()
            ->values();
    }

    private function classifyWorkStory(Post $story, array $archives): ?array
    {
        $titleSlug = Str::slug($story->title);
        if (str_starts_with($titleSlug, 'annual-report')) {
            return null;
        }

        foreach ($archives as $areaSlug => $archive) {
            foreach ($archive['subheadings'] as $subheading) {
                foreach ($subheading['matches'] as $pattern) {
                    if ($pattern !== '' && str_contains($titleSlug, $pattern)) {
                        return ['area' => $areaSlug, 'subheading' => $subheading['slug']];
                    }
                }
            }
        }

        foreach ($archives as $areaSlug => $archive) {
            if ($story->category?->slug === $archive['category_slug']) {
                return ['area' => $areaSlug, 'subheading' => $archive['default_subheading']];
            }
        }

        if ($story->category?->slug === 'news') {
            return [
                'area' => 'gender-mainstreaming-and-social-inclusion',
                'subheading' => $archives['gender-mainstreaming-and-social-inclusion']['default_subheading'],
            ];
        }

        return null;
    }

    public function projects(Request $request)
    {
        $projects = Project::published()->with(['category', 'focusArea'])->when($request->filled('q'), fn ($query) => $query->where(fn ($sub) => $sub->where('title', 'like', '%'.$request->string('q').'%')->orWhere('excerpt', 'like', '%'.$request->string('q').'%')))->when($request->filled('category'), fn ($query) => $query->whereHas('category', fn ($category) => $category->where('slug', $request->string('category'))))->latest('published_at')->paginate(9)->withQueryString();

        return view('pages.projects', ['projects' => $projects, 'categories' => ProjectCategory::orderBy('name')->get()]);
    }

    public function project(Project $project)
    {
        abort_unless($project->status !== 'draft' && $project->published_at && $project->published_at->isPast(), 404);
        $project->load(['category', 'focusArea', 'images']);
        return view('pages.project', compact('project'));
    }

    public function impact()
    {
        return view('pages.impact', ['statistics' => ImpactStatistic::where('is_published', true)->orderBy('sort_order')->get(), 'projects' => Project::published()->latest('published_at')->take(3)->get()]);
    }

    public function stories(Request $request)
    {
        $stories = Post::published()->with(['category', 'author'])->when($request->filled('q'), fn ($query) => $query->where(fn ($sub) => $sub->where('title', 'like', '%'.$request->string('q').'%')->orWhere('excerpt', 'like', '%'.$request->string('q').'%')))->when($request->filled('category'), fn ($query) => $query->whereHas('category', fn ($category) => $category->where('slug', $request->string('category'))))->latest('published_at')->paginate(9)->withQueryString();
        return view('pages.stories', ['stories' => $stories]);
    }

    public function annualReports()
    {
        return view('pages.documents', [
            'kind' => 'Annual reports',
            'eyebrow' => 'Accountability',
            'title' => 'Reports from the work.',
            'description' => 'Read and download the published annual reports from Renel Ghana Foundation.',
            'documents' => collect(config('renel.documents'))->where('type', 'Annual report')->values(),
        ]);
    }

    public function newsletters()
    {
        return view('pages.documents', [
            'kind' => 'Newsletters',
            'eyebrow' => 'From Renel',
            'title' => 'News and notes from the foundation.',
            'description' => 'Read the published newsletters and updates from Renel Ghana Foundation.',
            'documents' => collect(config('renel.documents'))->where('type', 'Newsletter')->values(),
        ]);
    }

    public function events()
    {
        return view('pages.events', ['events' => collect(config('renel.events'))->map(fn (array $event) => $event + ['date_object' => \Illuminate\Support\Carbon::parse($event['date'])])]);
    }

    public function gallery()
    {
        return view('pages.gallery', [
            'photos' => Post::published()->whereNotNull('featured_image_url')->latest('published_at')->take(18)->get(['title', 'slug', 'featured_image_url', 'image_alt', 'published_at']),
        ]);
    }

    public function donations()
    {
        return view('pages.donations', ['causes' => $this->causeCards()]);
    }

    public function story(Post $post)
    {
        abort_unless($post->is_published && $post->published_at && $post->published_at->isPast(), 404);
        return view('pages.story', ['story' => $post->load(['category', 'author'])]);
    }

    public function involved() { return view('pages.involved'); }
    public function contact() { return view('pages.contact'); }

    public function page(Page $page)
    {
        abort_unless($page->is_published, 404);
        return view('pages.page', compact('page'));
    }

    public function donate()
    {
        return view('pages.donate', [
            'projects' => Project::published()->orderBy('title')->get(),
            'causes' => config('renel.causes'),
            'paymentsEnabled' => app(\App\Services\Payments\PaymentGatewayManager::class)->available(),
            'paymentGateway' => app(\App\Services\Payments\PaymentGatewayManager::class)->defaultGateway(),
        ]);
    }

    private function causeCards()
    {
        return collect(config('renel.causes'))->map(function (array $cause): array {
            $categorySlug = $cause['category'] === 'Gender Mainstreaming and Social Inclusion'
                ? 'gender-mainstreaming-social-inclusion'
                : \Illuminate\Support\Str::slug($cause['category']);
            $image = $cause['image'] ?? Post::published()->whereNotNull('featured_image_url')
                ->where('title', 'like', '%'.$cause['title'].'%')->latest('published_at')->value('featured_image_url');

            if (! $image) {
                $image = Post::published()->whereNotNull('featured_image_url')
                    ->whereHas('category', fn ($query) => $query->where('slug', $categorySlug))
                    ->latest('published_at')->value('featured_image_url');
            }

            return $cause + ['image' => $image];
        });
    }

    public function sitemap()
    {
        return response()->view('sitemap', [
            'projects' => Project::published()->whereDoesntHave('seoMetadata', fn ($query) => $query->where('no_index', true))->get(),
            'stories' => Post::published()->whereDoesntHave('seoMetadata', fn ($query) => $query->where('no_index', true))->get(),
            'focusAreas' => FocusArea::where('is_published', true)->whereDoesntHave('seoMetadata', fn ($query) => $query->where('no_index', true))->get(),
            'pages' => Page::where('is_published', true)->whereDoesntHave('seoMetadata', fn ($query) => $query->where('no_index', true))->get(),
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $body = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /payments/\nDisallow: /donations/\n\nSitemap: ".route('sitemap')."\n";
        return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
