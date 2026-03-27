export default defineEventHandler(async (_event) => {
  // Mock news data
  const news = [
    {
      id: 1,
      title: 'Interest Rates Drop to Historic Lows',
      slug: 'interest-rates-historic-lows',
      excerpt: 'Federal Reserve announces new policies that could benefit home buyers.',
      content: 'In a surprising move, the Federal Reserve has announced...',
      category: 'Market News',
      tags: ['interest-rates', 'federal-reserve', 'mortgage'],
      date: new Date('2024-01-25'),
      image: 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800',
      source: 'Real Estate Weekly',
      published: true,
    },
    {
      id: 2,
      title: 'New Housing Development Approved Downtown',
      slug: 'new-housing-development-downtown',
      excerpt: 'City council approves 500-unit mixed-use development project.',
      content: 'The city council has unanimously approved a major housing development...',
      category: 'Local News',
      tags: ['development', 'downtown', 'housing'],
      date: new Date('2024-01-23'),
      image: 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800',
      source: 'City Planning News',
      published: true,
    },
    {
      id: 3,
      title: 'Green Building Incentives Announced',
      slug: 'green-building-incentives',
      excerpt: 'New state programs offer tax breaks for environmentally friendly construction.',
      content: 'The state government has launched new incentive programs...',
      category: 'Policy News',
      tags: ['green-building', 'incentives', 'environment'],
      date: new Date('2024-01-21'),
      image: 'https://images.unsplash.com/photo-1518495973542-4542c06a5843?w=800',
      source: 'Green Real Estate Today',
      published: true,
    },
  ]

  return {
    data: news.slice(0, 3),
    total: news.length,
    success: true,
  }
})
