<?php

namespace Database\Seeders;

use App\Models\FocusArea;
use App\Models\Menu;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\TeamMember;
use App\Models\Testimonial;
use DOMDocument;
use DOMNode;
use DOMText;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class RenelSiteSeeder extends Seeder
{
    private array $imagePaths = [];

    public function run(): void
    {
        $this->imagePaths = collect($this->json('renel-media.json'))->pluck('path', 'source')->all();
        $this->seedMenus();
        $this->seedFocusAreas();
        $this->seedTeam();
        $this->seedTestimonials();
        $this->seedStories();
        $this->syncFocusAreaImages();
    }

    private function seedMenus(): void
    {
        foreach (['primary', 'footer'] as $name) {
            Menu::updateOrCreate(['name' => $name], ['items' => config('renel.menus.'.$name)]);
        }
    }

    private function seedFocusAreas(): void
    {
        $areas = [
            [
                'title' => 'Health',
                'slug' => 'health',
                'introduction' => 'Renel Ghana Foundation works on reproductive and sexual health rights, HIV, and water, sanitation and hygiene.',
                'challenges' => 'Child marriage, female genital mutilation, teenage pregnancy, menstrual hygiene myths and access to reproductive health services are the foundation’s sexual and reproductive health rights focus. Renel’s research and programmes address the factors that help women, men and youth make informed decisions about their reproductive and sexual health.',
                'interventions' => 'Programmes increase access to safe and affordable contraceptives and provide confidential, culturally sensitive counselling on family planning and the prevention of sexually transmitted infections and HIV. Renel works with partners to combat gender-based violence and builds support within families and communities. The foundation also challenges harmful gender norms linked to HIV and supports female caregivers with income-generation skills.',
                'outcomes' => 'Renel works across all 16 regions of Ghana to support clean water, reliable sanitation and basic hygiene in rural and urban communities, including in emergencies. The foundation works to improve WASH results through community empowerment, school support, humanitarian action, sustainability and partnerships.',
                'image_url' => '/images/renel/518.webp',
                'sort_order' => 1,
            ],
            [
                'title' => 'Education',
                'slug' => 'education',
                'introduction' => 'Renel’s primary goal in education is to help Ghana fulfil international and local laws and policies in the direction of Education for All.',
                'challenges' => 'Out-of-school children need routes into complementary basic education and mainstream schools. Learners with disabilities need functional assessment and inclusive local policy implementation. Young people and adults also need training that responds to labour market needs.',
                'interventions' => 'Renel educates communities about Ghana’s Complementary Basic Education programme through policy reviews, research and training. It identifies cases for functional assessment and sensitizes communities, parents and traditional authorities on the Inclusive Education Policy and its Minimum Standards and Guidelines. Technical and vocational education and training prepares youth and adults for the labour market.',
                'outcomes' => 'The work supports children to enrol in complementary basic education and transfer to mainstream schools, advances the effective implementation of inclusive education at the local level, and helps youth and adults prepare for work.',
                'image_url' => '/images/renel/010.webp',
                'sort_order' => 2,
            ],
            [
                'title' => 'Gender Mainstreaming and Social Inclusion',
                'slug' => 'gender-mainstreaming-social-inclusion',
                'introduction' => 'Renel’s strategies transform unequal power dynamics and gender and social norms affecting marginalized people, including women, men, boys, girls, persons with disabilities, and racial and ethnic minorities.',
                'challenges' => 'Poverty, abuse, gender-based violence and unequal social norms can restrict education, leadership, safety and participation. Girls may face barriers to moving from primary to secondary school; young people may lack a voice in decisions that affect their communities.',
                'interventions' => 'Programmes address girls’ education, women and girls’ leadership and empowerment, gender-based violence, youth activism, civic participation, peace-building and youth development. Work includes literacy, mentoring, scholarships and school supplies; community radio, theatre and research; and youth training in leadership, decision-making, conflict mitigation and teamwork.',
                'outcomes' => 'The foundation works to help women, girls and young people access education, develop leadership, participate in civic life and contribute to safer, more inclusive communities.',
                'image_url' => '/images/renel/019.webp',
                'sort_order' => 3,
            ],
            [
                'title' => 'Climate Change, Environmental Protection and Disaster Management',
                'slug' => 'environment',
                'introduction' => 'Renel supports communities to protect natural resources, respond to climate-related challenges and strengthen local resilience.',
                'challenges' => 'Climate-induced water challenges and land degradation can affect communities’ health, productive capacity and economic security. Emergency preparedness and response, including the COVID-19 pandemic, are also priorities for the foundation.',
                'interventions' => 'Renel supports youth groups and the formation of environmental protection and conservation clubs in schools and communities. It promotes ecotourism, forest and land conservation, land reclamation and restoration in mining areas, and communication systems for sharing weather and adaptation information. Staff also build agricultural extension workers’ knowledge of natural resource management through hands-on training.',
                'outcomes' => 'The foundation works to improve the productive capacity of land, strengthen the economic base of communities and build knowledge for environmental protection and climate adaptation.',
                'image_url' => '/images/renel/009.webp',
                'sort_order' => 4,
            ],
        ];

        $slugs = [];
        foreach ($areas as $area) {
            $slugs[] = $area['slug'];
            FocusArea::updateOrCreate(['slug' => $area['slug']], $area + ['is_published' => true]);
        }

        FocusArea::whereNotIn('slug', $slugs)->update(['is_published' => false]);
    }

    private function seedTeam(): void
    {
        $team = [
            ['Dr. Angela Adwoa Asare Affran', 'Board chair', 'Dr. Angela Adwoa Asare Affran is a prominent Ghanaian educator, disability rights advocate, gender and inclusive education specialist with over 20 years of experience. She currently serves as a Technical Advisor at T-TEL in Ghana.', '/images/renel/528.webp'],
            ['Mr. Auberon Jeleel Odoom', 'Board member', 'Executive Director of Inclusion Ghana and Board Chair of Inclusion Africa. An organisation development expert, disability rights advocate, and development strategist with over 15 years of experience in inclusive programming, policy formulation, and advocacy across Africa and globally. He has a strong track record of leading national and international disability-inclusive development initiatives, influencing policy and legislative reforms, and fostering collaboration with UN agencies, INGOs, organisations of persons with disabilities, and civil society. His areas of expertise include leadership and management, participatory grantmaking, gender and social inclusion, resource mobilisation, partnership development, and monitoring and evaluation.', '/images/renel/531.webp'],
            ['Madam Victoria Ama Asieduwaa', 'Board member', 'Madam Victoria Ama Asieduwaa is a prominent Ghanaian lawyer, state prosecutor, and security analyst. She serves as a Principal State Attorney at the Office of the Attorney General and is on secondment as a Crime and Criminality Analyst at the National Centre for Coordination of Early Warning and Response Mechanism (NCCRM).', '/images/renel/532.webp'],
            ['Dr. Abubakar Marzuq Azindoo', 'Board member', 'Dr. Abubakar Marzuq Azindoo is a lecturer, journalist, and researcher on a wide range of issues in language, education, and religion. He is Personal Assistant to the National Chief Imam of Ghana, the executive director of the Islamic Peace and Security Council (IPASEC), and a member of the Governing Board of the Ghana Education Trust Fund (GETFund).', '/images/renel/529.webp'],
            ['Madam Rhoda Ayerkie Quarshie', 'Board member', 'An accomplished quantitative finance professional and emerging leader with expertise in public and private finance, risk management, and advanced analytics. She serves as Assistant Vice President and Quantitative Finance Analyst at Bank of America, where she leads the development of risk models and frameworks spanning model development, financial market risk, and credit risk, integrating advanced statistical modeling to strengthen risk oversight, regulatory reporting, and business decision-making. Rhoda holds an MSc in Mathematics from Southeast Missouri State University, USA, and a BSc in Actuarial Science (First Class Honours) from the University of Cape Coast, Ghana. Her academic excellence earned her multiple awards, and she was actively involved in leadership and civic roles with organisations such as the NCCE, CHRAJ, and the National Actuarial Science Students Association, Ghana, where she served as Women’s Commissioner, driving mentorship and empowerment initiatives for women and youth.', '/images/renel/530.webp'],
            ['Mamaga Akua Broni II', 'Founder', null, null],
            ['Nelson Richardson-Mandela', 'Executive Director', null, null],
            ['Bernice Ocran Dodoo', 'Head of Programs', null, null],
            ['Miraim Dwamena', 'Head of Gender and Advocacy', null, null],
            ['Stephen Armah', 'Head of Finance', null, null],
            ['Esther Bostyoe', 'Head of Human Resource', null, null],
            ['Palham Kwesi Oyiye', 'Legal and Partnership Manager', null, null],
            ['Dennis Folikuma', 'Monitoring, Evaluation, Accountability and Learning Officer (MEAL)', null, null],
            ['Oswald Zahson', 'Persons with Disabilities (PWD) Project Coordinator', null, '/images/renel/533.webp'],
            ['Anita Quayson', 'Middle Zonal Coordinator', null, null],
            ['Sarah Kekeli Akunor', 'Southern Zonal Coordinator', null, null],
            ['Emmanuel Ofori', 'Communications & IT', null, null],
            ['Queen Doe', 'Grants and Partnership Coordinator', null, null],
            ['Mahei Barikisu', 'Administration and Finance Officer', null, null],
        ];

        foreach ($team as $index => [$name, $role, $biography, $image]) {
            TeamMember::updateOrCreate(['name' => $name], [
                'role' => $role,
                'biography' => $biography,
                'image_url' => $image,
                'sort_order' => $index + 1,
                'is_published' => true,
            ]);
        }

        TeamMember::whereNotIn('name', collect($team)->pluck(0))->update(['is_published' => false]);
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            ['Mamaga Akua Broni II', 'Founder / Executive Director, Renel Ghana Foundation', 'I have witnessed firsthand the incredible impact that a dedicated community can have on the lives of those in need. Our mission has always been to empower individuals and transform communities through sustainable initiatives. Together, we are not just changing lives; we are creating a brighter future for generations to come.'],
            ['Hon. Abla Dzifa Gomashie', 'MP for Ketu South Constituency, Ghana', 'NGOs and organizations should give support to women that have performed well. Don’t let the support be a one time event but a continuous thing. Don’t just empower but also help maintain them because it is hard to be up there.'],
            ['Mrs Levlyn Konadu Asiedu', 'National Coordinator, CSOs Platform', 'NGOs should form a platform to train young ladies who have lost elections. If you don’t get a seat at the table, then bring yourself to the table.'],
            ['Dr. Peter Obeng-Asamoa', 'Country Director, Ghana Blind Union', 'Identify the potentials of young people, hold their hand and bring them up. Let the young people understand it is a journey that comes with difficulties. So they should keep their focus on their goals.'],
        ];

        foreach ($testimonials as [$name, $attribution, $quote]) {
            Testimonial::updateOrCreate(['person_name' => $name], [
                'attribution' => $attribution,
                'quote' => $quote,
                'is_published' => true,
            ]);
        }
    }

    private function seedStories(): void
    {
        $categories = [
            63 => ['Education', 'education'],
            65 => ['Environment', 'environment'],
            64 => ['Gender Mainstreaming & Social Inclusion', 'gender-mainstreaming-social-inclusion'],
            66 => ['Health', 'health'],
            93 => ['News & blogs', 'news'],
            101 => ['Newsletters', 'newsletters'],
            94 => ['Our work', 'our-work'],
            1 => ['News & blogs', 'news'],
        ];
        $categoryIds = [];
        foreach ($categories as $sourceId => [$name, $slug]) {
            $categoryIds[$sourceId] = PostCategory::updateOrCreate(['slug' => $slug], ['name' => $name])->id;
        }

        $featuredImages = collect($this->json('renel-featured-images.json'))->keyBy('id');
        $sourcePosts = $this->json('renel-posts.json');

        foreach ($sourcePosts as $sourcePost) {
            $sourceCategory = collect($sourcePost['categories'] ?? [])
                ->first(fn (int $id) => isset($categoryIds[$id]) && $id !== 1);
            $categoryId = $categoryIds[$sourceCategory ?? 1];
            $body = $this->sanitizeHtml($sourcePost['content']['rendered'] ?? '');
            $media = $featuredImages->get($sourcePost['featured_media'] ?? 0);
            $featurePath = $media ? ($this->imagePaths[$media['source_url']] ?? null) : null;
            $firstBodyImage = collect($this->imagePaths)->first(fn (string $path, string $source) => str_contains($body, '/'.$path));

            if (! $featurePath && $firstBodyImage) {
                $featurePath = $firstBodyImage;
            }

            $title = $this->plainText($sourcePost['title']['rendered'] ?? 'Untitled story');
            $excerpt = Str::limit($this->plainText($sourcePost['excerpt']['rendered'] ?? ''), 490, '…');
            $sourceSlug = rawurldecode((string) ($sourcePost['slug'] ?? ''));
            $slug = Str::slug($sourceSlug !== '' ? $sourceSlug : $title);

            if (strlen($slug) > 191) {
                $suffix = '-'.substr(hash('sha256', $slug), 0, 12);
                $slug = rtrim(substr($slug, 0, 191 - strlen($suffix)), '-').$suffix;
            }

            Post::updateOrCreate(['slug' => $slug], [
                'post_category_id' => $categoryId,
                'user_id' => null,
                'title' => $title,
                'excerpt' => $excerpt,
                'body' => $body,
                'featured_image_url' => $featurePath ? '/'.$featurePath : null,
                'image_alt' => $media['alt_text'] ?? $title,
                'is_published' => true,
                'published_at' => Carbon::parse($sourcePost['date']),
            ]);
        }
    }

    private function syncFocusAreaImages(): void
    {
        $categories = [
            'health' => 'health',
            'education' => 'education',
            'gender-mainstreaming-social-inclusion' => 'gender-mainstreaming-social-inclusion',
            'environment' => 'environment',
        ];

        foreach ($categories as $areaSlug => $categorySlug) {
            $image = Post::published()->whereNotNull('featured_image_url')
                ->whereHas('category', fn ($query) => $query->where('slug', $categorySlug))
                ->latest('published_at')->value('featured_image_url');

            if ($image) {
                FocusArea::where('slug', $areaSlug)->update(['image_url' => $image]);
            }
        }
    }

    private function sanitizeHtml(string $html): string
    {
        $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $html = preg_replace('/<(script|style|iframe|object|embed|form|noscript)\b[^>]*>.*?<\/\1\s*>/is', '', $html) ?? '';
        $html = preg_replace('/<(script|style|iframe|object|embed|form|noscript)\b[^>]*\/?\s*>/is', '', $html) ?? '';

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><html><body><div id="renel-content">'.$html.'</div></body></html>', LIBXML_NONET | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('renel-content');
        if (! $root) {
            return nl2br(e($this->plainText($html)));
        }

        $clean = '';
        foreach ($root->childNodes as $child) {
            $clean .= $this->safeNode($child);
        }

        return trim($clean);
    }

    private function safeNode(DOMNode $node): string
    {
        if ($node instanceof DOMText) {
            return e($node->nodeValue ?? '');
        }

        if ($node->nodeType !== XML_ELEMENT_NODE) {
            return '';
        }

        $tag = strtolower($node->nodeName);
        if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'noscript'], true)) {
            return '';
        }

        if ($tag === 'img') {
            $source = trim($node->attributes?->getNamedItem('src')?->nodeValue ?? '');
            $local = $this->imagePaths[$source] ?? null;
            if (! $local) {
                $path = parse_url($source, PHP_URL_PATH);
                foreach ($this->imagePaths as $original => $mapped) {
                    if ($path && parse_url($original, PHP_URL_PATH) === $path) {
                        $local = $mapped;
                        break;
                    }
                }
            }
            if (! $local) {
                return '';
            }

            $alt = trim($node->attributes?->getNamedItem('alt')?->nodeValue ?? '');
            return '<img src="/'.e($local).'" alt="'.e($alt).'" loading="lazy">';
        }

        $children = '';
        foreach ($node->childNodes as $child) {
            $children .= $this->safeNode($child);
        }

        $allowed = ['p', 'h2', 'h3', 'h4', 'strong', 'b', 'em', 'i', 'ul', 'ol', 'li', 'blockquote', 'figure', 'figcaption', 'a', 'br', 'hr', 'table', 'thead', 'tbody', 'tr', 'th', 'td'];
        if (! in_array($tag, $allowed, true)) {
            return $children;
        }

        if ($tag === 'br' || $tag === 'hr') {
            return '<'.$tag.'>';
        }

        if ($tag === 'a') {
            $href = trim($node->attributes?->getNamedItem('href')?->nodeValue ?? '');
            $href = $this->localDocumentUrl($href);
            $scheme = strtolower((string) parse_url($href, PHP_URL_SCHEME));
            if (! $href || ($scheme && ! in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) || str_starts_with($href, '//')) {
                return $children;
            }

            $external = in_array($scheme, ['http', 'https'], true);
            return '<a href="'.e($href).'"'.($external ? ' target="_blank" rel="noopener noreferrer"' : '').'>'.$children.'</a>';
        }

        return '<'.$tag.'>'.$children.'</'.$tag.'>';
    }

    private function localDocumentUrl(string $url): string
    {
        $documents = [
            'https://renelglobal.org/wp-content/uploads/2025/10/Renel-Ghana-Annual-Report-2024.pdf' => '/documents/renel-ghana-annual-report-2024.pdf',
            'https://renelglobal.org/wp-content/uploads/2025/07/Renel-Newsletter-2.pdf' => '/documents/renel-newsletter-january-march-2025.pdf',
        ];

        return $documents[$url] ?? $url;
    }

    private function plainText(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    }

    private function json(string $name): array
    {
        $path = database_path('seeders/data/'.$name);
        if (! File::exists($path)) {
            return [];
        }

        return json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
    }
}
