import { View, Text, ScrollView, Pressable, StyleSheet } from 'react-native'
import { useLocalSearchParams, router } from 'expo-router'
import { Image } from 'expo-image'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useBlogPost } from '@/hooks/api/useBlog'
import LoadingSpinner from '@/components/common/LoadingSpinner'

export default function BlogPostScreen() {
  const { slug } = useLocalSearchParams<{ slug: string }>()
  const insets = useSafeAreaInsets()
  const { data: post, isLoading } = useBlogPost(slug)

  if (isLoading || !post) {
    return <LoadingSpinner fullScreen />
  }

  return (
    <ScrollView
      style={[styles.container, { paddingTop: insets.top }]}
      showsVerticalScrollIndicator={false}
    >
      {/* Header */}
      <Pressable onPress={() => router.back()} style={styles.backButton}>
        <Ionicons name="arrow-back" size={24} color={Colors.gray[800]} />
      </Pressable>

      {(post as any).featured_image?.url && (
        <Image
          source={{ uri: (post as any).featured_image.url }}
          style={styles.heroImage}
          contentFit="cover"
        />
      )}

      <View style={styles.content}>
        <Text style={styles.title}>{(post as any).title}</Text>

        {(post as any).author?.name && (
          <Text style={styles.author}>Irta: {(post as any).author.name}</Text>
        )}

        <Text style={styles.body}>
          {(post as any).content || (post as any).body || ''}
        </Text>
      </View>
    </ScrollView>
  )
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  backButton: {
    padding: 16,
  },
  heroImage: {
    width: '100%',
    height: 220,
  },
  content: {
    padding: 20,
    gap: 12,
  },
  title: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 24,
    color: Colors.gray[900],
    lineHeight: 32,
  },
  author: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[500],
  },
  body: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 16,
    color: Colors.gray[700],
    lineHeight: 26,
  },
})
