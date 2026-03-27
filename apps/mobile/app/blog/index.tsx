import { View, Text, FlatList, Pressable, StyleSheet } from 'react-native'
import { Image } from 'expo-image'
import { router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Colors } from '@/constants/colors'
import { useBlogPosts } from '@/hooks/api/useBlog'
import Card from '@/components/ui/Card'
import LoadingSpinner from '@/components/common/LoadingSpinner'

export default function BlogScreen() {
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const { data, isLoading, fetchNextPage, hasNextPage } = useBlogPosts()

  const posts = data?.pages.flatMap((p: any) => p.data) || []

  return (
    <View style={[styles.container, { paddingTop: insets.top }]}>
      <Text style={styles.title}>{t('home.latestBlog')}</Text>

      {isLoading ? (
        <LoadingSpinner fullScreen />
      ) : (
        <FlatList
          data={posts}
          keyExtractor={(item: any) => String(item.id)}
          contentContainerStyle={styles.list}
          onEndReached={() => hasNextPage && fetchNextPage()}
          onEndReachedThreshold={0.5}
          renderItem={({ item }: { item: any }) => (
            <Pressable onPress={() => router.push(`/blog/${item.slug || item.id}`)}>
              <Card style={styles.postCard}>
                {item.featured_image?.url && (
                  <Image
                    source={{ uri: item.featured_image.url }}
                    style={styles.postImage}
                    contentFit="cover"
                  />
                )}
                <View style={styles.postInfo}>
                  <Text style={styles.postTitle} numberOfLines={2}>
                    {item.title}
                  </Text>
                  <Text style={styles.postExcerpt} numberOfLines={2}>
                    {item.excerpt || ''}
                  </Text>
                </View>
              </Card>
            </Pressable>
          )}
        />
      )}
    </View>
  )
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  title: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 24,
    color: Colors.gray[900],
    paddingHorizontal: 16,
    paddingVertical: 12,
  },
  list: {
    padding: 16,
    gap: 16,
  },
  postCard: {
    padding: 0,
    overflow: 'hidden',
  },
  postImage: {
    width: '100%',
    height: 180,
  },
  postInfo: {
    padding: 16,
    gap: 6,
  },
  postTitle: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 18,
    color: Colors.gray[900],
  },
  postExcerpt: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[500],
    lineHeight: 20,
  },
})
