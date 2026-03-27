export default defineEventHandler(async (event) => {
  const slug = getRouterParam(event, 'slug')

  // Mock blog posts data (same as in index.get.ts)
  const blogPosts = [
    {
      id: 1,
      title: '7 Kulcsfontosságú Tipp Lakásvásárláshoz 2025-ben – Amit Minden Vevőnek Tudnia Kell',
      slug: '10-essential-tips-first-time-home-buyers',
      excerpt: 'Szeretnél lakást venni 2025-ben? Mutatjuk, mire kell figyelned a mai piaci körülmények között!',
      content: `<p>A lakásvásárlás életünk egyik legnagyobb döntése – és 2025-ben különösen fontos, hogy jól informáltan vágjunk bele. Az elmúlt években jelentősen változott az ingatlanpiac, új szabályozások léptek életbe, és a finanszírozási lehetőségek is átalakultak. Ebben a cikkben összegyűjtöttük a legfontosabb tippeket, amelyek segítenek neked a sikeres lakásvásárlásban.</p>
<h2>1. Határozd Meg Reális Költségvetésed</h2>
<p>Sokan elkövetik azt a hibát, hogy csak a lakás árát veszik figyelembe. Pedig számolnod kell:</p>

<ul>
<li>Az illetékkel (4% a lakás értékéből)</li>
<li>Közjegyzői költségekkel (200-500 ezer Ft)</li>
<li>Energetikai tanúsítvánnyal</li>
<li>Esetleges hitel költségeivel</li>
<li>Biztosításokkal</li>
</ul>

Praktikus tanács: Számolj úgy, hogy a lakás ára mellett még 8-10%-kal több pénzre lesz szükséged a járulékos költségekre.
2. Vizsgáld Meg a Hitellehetőségeket Alaposan
2025-ben a bankok különösen szigorúak a hitelezés terén. Fontos:

Legalább 3 bank ajánlatát kérd be
Figyelj a THM-re, ne csak a kamatra
Vedd figyelembe a futamidő hosszát
Számolj azzal, hogy 10-20% önerő szükséges

Hasznos tipp: A munkáltatói igazolást és jövedelemigazolásokat már a lakáskeresés előtt szerezd be – így gyorsabban tudsz reagálni egy jó ajánlatra.
3. Helyszín, Helyszín, Helyszín
A három legfontosabb szempont az ingatlanoknál: elhelyezkedés, elhelyezkedés és elhelyezkedés. Vizsgáld meg:

Tömegközlekedési kapcsolatokat
Közeli szolgáltatásokat (bolt, orvos, iskola)
A környék fejlődési terveit
Parkolási lehetőségeket
Zajszintet különböző napszakokban

Profi tipp: Látogasd meg a környéket hétköznap reggel, délután és hétvégén is – így reális képet kapsz az ottani életről.
4. Ne Hagyd Figyelmen Kívül a Rejtett Hibákat
Egy profi szemrevételezés során figyeld meg:

A falak állapotát (repedések, nedvesség)
Nyílászárók minőségét
Fűtési rendszer korát és állapotát
Vízvezeték és elektromos hálózat állapotát
Tetőszerkezet állapotát (társasházban is!)

Fontos: Ha bizonytalan vagy, kérj szakértői véleményt – ez néhány tízezer forint, de akár milliós problémáktól óvhat meg.
5. Ismerd a Jogi Buktatókat
2025-ben különösen fontos:

Az energetikai tanúsítvány megléte
Társasházi közös költség tartozások ellenőrzése
Építési engedélyek és használatbavételi engedélyek megléte
Esetleges terhek és előjegyezések vizsgálata a tulajdoni lapon

Jogi tipp: Mindig kérj ügyvédi segítséget az adásvételi szerződés átnézéséhez – ez megtérülő befektetés.
6. Alkudj Okosan
A tárgyalás művészete:

Készülj fel piaci árakkal
Mutass érdeklődést, de ne légy túl lelkes
Ha több hibát találsz, ezeket összegezve használd fel
Kínálj reális árat, ne sértő alacsonyat
Legyél rugalmas az átadás időpontjában

Alkudozási tipp: Gyakran a gyors ügyintézés vagy a készpénzes fizetés is alkupozíciót jelent.
7. A Jövőre is Gondolj
Vásárlás előtt tedd fel magadnak ezeket a kérdéseket:

Mennyi ideig szeretnék itt lakni?
Bővül-e a család a közeljövőben?
Mennyire fontos az ingatlam értékállósága?
Milyen változások várhatók a környéken?

Összefoglalás
A lakásvásárlás 2025-ben komoly felkészülést igényel, de a megfelelő tippekkel és szakértői segítséggel sikeres lehet. Ne siess, alaposan vizsgálj meg minden lehetőséget, és ne félj szakértőktől tanácsot kérni.
Emlékezz: A legjobb befektetés az, amelyet alaposan megtervezel és körültekintően hajts végre.`,
      author: {
        name: 'James',
        avatar:
          'https://media.licdn.com/dms/image/v2/D4D03AQF8YbdYM3ZMrQ/profile-displayphoto-shrink_400_400/profile-displayphoto-shrink_400_400/0/1726575496350?e=1761782400&v=beta&t=Q9STFrbRoX3KR9ZDNZleKe5o9-20W5YJgsHTBHu_-2I',
        bio: 'Real Estate Expert with 10+ years experience',
      },
      category: 'Buying Tips',
      tags: ['first-time-buyers', 'tips', 'mortgage', 'home-inspection'],
      date: new Date('2024-01-20'),
      image:
        'https://plus.unsplash.com/premium_photo-1663054218741-a3cada11f993?q=80&w=2940&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
      readTime: 8,
      views: 1247,
      published: true,
    },
    {
      id: 2,
      title: 'Market Trends 2024: What to Expect in Real Estate',
      slug: 'market-trends-2024-real-estate',
      excerpt: 'Comprehensive analysis of current real estate market trends and predictions for 2024.',
      content: `<h2>The Current State of Real Estate</h2>
      <p>The real estate market continues to evolve rapidly in 2024, with several key trends shaping the landscape for both buyers and sellers.</p>

      <h3>Interest Rate Impact</h3>
      <p>Interest rates have stabilized somewhat after the dramatic increases of 2022-2023, but they remain elevated compared to historical lows. This has created new dynamics in the market.</p>

      <h3>Regional Variations</h3>
      <p>Different markets are experiencing varying conditions. While some coastal areas see cooling, inland markets remain competitive.</p>

      <blockquote>The key to success in today's market is understanding local conditions and timing your decisions accordingly.</blockquote>

      <h3>Technology's Role</h3>
      <p>PropTech continues to revolutionize how we buy, sell, and invest in real estate. From virtual tours to AI-powered valuations, technology is making the process more efficient.</p>

      <h3>What to Watch</h3>
      <ul>
        <li>Employment rates and economic indicators</li>
        <li>Construction and housing supply</li>
        <li>Government policy changes</li>
        <li>Demographic shifts and migration patterns</li>
      </ul>`,
      author: {
        name: 'Mike Chen',
        avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150',
        bio: 'Market Analyst and Investment Strategist',
      },
      category: 'Market Analysis',
      tags: ['market-trends', '2024', 'predictions', 'analysis'],
      date: new Date('2024-01-18'),
      image: 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800',
      readTime: 10,
      views: 892,
      published: true,
    },
    {
      id: 3,
      title: 'How to Stage Your Home for a Quick Sale',
      slug: 'how-to-stage-home-quick-sale',
      excerpt: 'Professional staging tips to make your home more appealing to potential buyers.',
      content: `<h2>The Power of Home Staging</h2>
      <p>Home staging can significantly impact how quickly your home sells and the final sale price. Studies show that staged homes sell 88% faster and for 20% more than non-staged homes.</p>

      <h3>Start with Decluttering</h3>
      <p>Remove personal items, excess furniture, and clutter. Buyers need to envision themselves living in the space.</p>

      <h3>Focus on Key Areas</h3>
      <p>Prioritize the living room, kitchen, master bedroom, and main bathroom. These areas have the most impact on buyer decisions.</p>

      <blockquote>Remember, you're not decorating for yourself—you're creating a space that appeals to the broadest range of potential buyers.</blockquote>

      <h3>Lighting Matters</h3>
      <p>Open curtains, clean windows, and add lamps to brighten dark corners. Good lighting makes spaces feel larger and more inviting.</p>

      <h3>Neutral Colors</h3>
      <p>Paint walls in neutral colors like beige, gray, or off-white. This allows buyers to imagine their own belongings in the space.</p>

      <h3>Curb Appeal</h3>
      <p>First impressions count. Ensure your lawn is mowed, flowers are planted, and the entrance is welcoming.</p>`,
      author: {
        name: 'Emily Davis',
        avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150',
        bio: 'Professional Home Stager',
      },
      category: 'Selling Tips',
      tags: ['staging', 'selling', 'home-improvement'],
      date: new Date('2024-01-15'),
      image: 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800',
      readTime: 6,
      views: 634,
      published: true,
    },
  ]

  // Find the post by slug
  const post = blogPosts.find((p) => p.slug === slug && p.published)

  if (!post) {
    throw createError({
      statusCode: 404,
      statusMessage: 'Blog post not found',
    })
  }

  return {
    data: post,
    success: true,
  }
})
