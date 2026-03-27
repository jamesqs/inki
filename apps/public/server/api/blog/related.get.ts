export default defineEventHandler(async (event) => {
  const query = getQuery(event)
  const category = query.category as string
  const exclude = query.exclude ? parseInt(query.exclude as string) : null
  const limit = query.limit ? parseInt(query.limit as string) : 3

  // Mock blog posts data (same as in other endpoints)
  const blogPosts = [
    {
      id: 1,
      title: '10 Essential Tips for First-Time Home Buyers',
      slug: '10-essential-tips-first-time-home-buyers',
      excerpt: 'Navigate your first home purchase with confidence using these expert tips and strategies.',
      content: 'Buying your first home is an exciting milestone...',
      author: {
        name: 'Sarah Johnson',
        avatar: 'https://images.unsplash.com/photo-1494790108755-2616b612b898?w=150',
        bio: 'Real Estate Expert with 10+ years experience',
      },
      category: 'Buying Tips',
      tags: ['first-time-buyers', 'tips', 'mortgage', 'home-inspection'],
      date: new Date('2024-01-20'),
      image: 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800',
      readTime: 8,
      views: 1247,
      published: true,
    },
    {
      id: 2,
      title: 'Market Trends 2024: What to Expect in Real Estate',
      slug: 'market-trends-2024-real-estate',
      excerpt: 'Comprehensive analysis of current real estate market trends and predictions for 2024.',
      content: 'The real estate market continues to evolve...',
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
      content: 'Home staging can significantly impact...',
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
    {
      id: 4,
      title: 'Understanding Mortgage Types: Fixed vs Variable',
      slug: 'understanding-mortgage-types-fixed-vs-variable',
      excerpt: 'A comprehensive guide to different mortgage options and which might be best for you.',
      content: 'Choosing the right mortgage is crucial...',
      author: {
        name: 'David Wilson',
        avatar: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150',
        bio: 'Mortgage Specialist',
      },
      category: 'Buying Tips',
      tags: ['mortgage', 'financing', 'loans'],
      date: new Date('2024-01-12'),
      image: 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=800',
      readTime: 7,
      views: 523,
      published: true,
    },
    {
      id: 5,
      title: 'Real Estate Investment Strategies for 2024',
      slug: 'real-estate-investment-strategies-2024',
      excerpt: 'Explore different investment approaches and find the strategy that works for your goals.',
      content: 'Real estate investment can be a powerful wealth building tool...',
      author: {
        name: 'Lisa Thompson',
        avatar: 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=150',
        bio: 'Investment Advisor',
      },
      category: 'Market Analysis',
      tags: ['investment', 'strategy', 'roi'],
      date: new Date('2024-01-10'),
      image: 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=800',
      readTime: 9,
      views: 756,
      published: true,
    },
    {
      id: 6,
      title: "Maximizing Your Home's Value Before Selling",
      slug: 'maximizing-home-value-before-selling',
      excerpt: "Simple improvements that can significantly increase your home's market value.",
      content: 'Small improvements can lead to big returns...',
      author: {
        name: 'Emily Davis',
        avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150',
        bio: 'Professional Home Stager',
      },
      category: 'Selling Tips',
      tags: ['home-improvement', 'value', 'selling'],
      date: new Date('2024-01-08'),
      image: 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800',
      readTime: 5,
      views: 412,
      published: true,
    },
  ]

  // Filter posts by category and exclude the current post
  let relatedPosts = blogPosts.filter((post) => {
    if (!post.published) return false
    if (exclude && post.id === exclude) return false
    if (category && post.category !== category) return false
    return true
  })

  // If we don't have enough posts in the same category, add some from other categories
  if (relatedPosts.length < limit) {
    const additionalPosts = blogPosts.filter((post) => {
      if (!post.published) return false
      if (exclude && post.id === exclude) return false
      if (category && post.category === category) return false // Don't add posts we already have
      return !relatedPosts.find((rp) => rp.id === post.id) // Don't add duplicates
    })

    relatedPosts = [...relatedPosts, ...additionalPosts]
  }

  // Sort by date (newest first) and limit results
  relatedPosts = relatedPosts.sort((a, b) => new Date(b.date).getTime() - new Date(a.date).getTime()).slice(0, limit)

  return {
    data: relatedPosts,
    success: true,
  }
})
