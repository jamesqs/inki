import { View, Text, ScrollView, Pressable, StyleSheet, FlatList } from 'react-native'
import { router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useFeaturedEstates } from '@/hooks/api/useEstates'
import PropertyCard from '@/components/property/PropertyCard'
import Button from '@/components/ui/Button'
import LoadingSpinner from '@/components/common/LoadingSpinner'

export default function HomeScreen() {
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const { data: featured, isLoading } = useFeaturedEstates(6)

  return (
    <ScrollView
      style={[styles.container, { paddingTop: insets.top }]}
      contentContainerStyle={styles.content}
      showsVerticalScrollIndicator={false}
    >
      {/* Hero Section */}
      <View style={styles.hero}>
        <Text style={styles.heroTitle}>{t('home.heroTitle')}</Text>
        <Text style={styles.heroSubtitle}>{t('home.heroSubtitle')}</Text>

        {/* Search Bar */}
        <Pressable
          style={styles.searchBar}
          onPress={() => router.push('/(tabs)/search')}
        >
          <Ionicons name="search-outline" size={20} color={Colors.gray[400]} />
          <Text style={styles.searchPlaceholder}>{t('common.search')}...</Text>
        </Pressable>

        {/* Quick filters */}
        <View style={styles.quickFilters}>
          <Pressable
            style={styles.quickFilter}
            onPress={() => router.push('/(tabs)/search')}
          >
            <Text style={styles.quickFilterText}>{t('search.sale')}</Text>
          </Pressable>
          <Pressable
            style={[styles.quickFilter, styles.quickFilterOutline]}
            onPress={() => router.push('/(tabs)/search')}
          >
            <Text style={[styles.quickFilterText, styles.quickFilterTextOutline]}>
              {t('search.rent')}
            </Text>
          </Pressable>
        </View>
      </View>

      {/* Featured Properties */}
      <View style={styles.section}>
        <View style={styles.sectionHeader}>
          <Text style={styles.sectionTitle}>{t('home.featured')}</Text>
          <Pressable onPress={() => router.push('/(tabs)/search')}>
            <Text style={styles.seeAll}>{t('common.seeAll')}</Text>
          </Pressable>
        </View>

        {isLoading ? (
          <LoadingSpinner />
        ) : (
          <FlatList
            horizontal
            data={featured || []}
            keyExtractor={(item) => String(item.id)}
            renderItem={({ item }) => (
              <View style={styles.featuredCard}>
                <PropertyCard property={item} fullWidth />
              </View>
            )}
            showsHorizontalScrollIndicator={false}
            contentContainerStyle={styles.featuredList}
          />
        )}
      </View>

      {/* CTA */}
      <View style={styles.ctaSection}>
        <Text style={styles.ctaTitle}>Elado vagy kiado ingatlanod van?</Text>
        <Text style={styles.ctaSubtitle}>Hirdesd meg az Inki-n es erd el tobb millio keresot!</Text>
        <Button
          title="Hirdetes feladasa"
          onPress={() => router.push('/(tabs)/publish')}
          size="lg"
          fullWidth
        />
      </View>
    </ScrollView>
  )
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  content: {
    paddingBottom: 32,
  },
  hero: {
    padding: 24,
    paddingTop: 16,
    backgroundColor: Colors.primary[50],
    borderBottomLeftRadius: 24,
    borderBottomRightRadius: 24,
  },
  heroTitle: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 28,
    color: Colors.gray[900],
    marginBottom: 8,
  },
  heroSubtitle: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 16,
    color: Colors.gray[600],
    marginBottom: 20,
  },
  searchBar: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    backgroundColor: Colors.white,
    paddingHorizontal: 16,
    paddingVertical: 14,
    borderRadius: 12,
    borderWidth: 1,
    borderColor: Colors.gray[200],
    shadowColor: Colors.black,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 4,
    elevation: 2,
  },
  searchPlaceholder: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 16,
    color: Colors.gray[400],
  },
  quickFilters: {
    flexDirection: 'row',
    gap: 12,
    marginTop: 16,
  },
  quickFilter: {
    flex: 1,
    paddingVertical: 10,
    borderRadius: 10,
    backgroundColor: Colors.primary.DEFAULT,
    alignItems: 'center',
  },
  quickFilterOutline: {
    backgroundColor: 'transparent',
    borderWidth: 1.5,
    borderColor: Colors.primary.DEFAULT,
  },
  quickFilterText: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 15,
    color: Colors.white,
  },
  quickFilterTextOutline: {
    color: Colors.primary.DEFAULT,
  },
  section: {
    marginTop: 28,
    paddingHorizontal: 16,
  },
  sectionHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 16,
  },
  sectionTitle: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 20,
    color: Colors.gray[900],
  },
  seeAll: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.primary.DEFAULT,
  },
  featuredList: {
    gap: 12,
  },
  featuredCard: {
    width: 280,
  },
  ctaSection: {
    margin: 16,
    marginTop: 32,
    padding: 24,
    backgroundColor: Colors.primary[50],
    borderRadius: 20,
    gap: 12,
  },
  ctaTitle: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 20,
    color: Colors.gray[900],
  },
  ctaSubtitle: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[600],
    lineHeight: 20,
  },
})
