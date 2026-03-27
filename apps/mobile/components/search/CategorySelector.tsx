import { useCallback } from 'react'
import { View, Text, ScrollView, Pressable, StyleSheet, ActivityIndicator } from 'react-native'
import { Colors } from '@/constants/colors'
import { useCategories, useSubcategories } from '@/hooks/api/useCategories'
import type { Category, Subcategory } from '@inki/types'

interface CategorySelectorProps {
  selectedCategory?: string
  selectedSubcategory?: string
  onCategoryChange: (slug: string | undefined) => void
  onSubcategoryChange: (slug: string | undefined) => void
}

export default function CategorySelector({
  selectedCategory,
  selectedSubcategory,
  onCategoryChange,
  onSubcategoryChange,
}: CategorySelectorProps) {
  const { data: categories } = useCategories()

  const selectedCategoryObj = (categories || []).find(
    (c) => c.slug === selectedCategory
  )

  const { data: subcategories, isLoading: subcategoriesLoading } = useSubcategories(
    selectedCategoryObj?.id
  )

  const handleCategoryPress = useCallback(
    (slug: string | undefined) => {
      onCategoryChange(slug)
      onSubcategoryChange(undefined)
    },
    [onCategoryChange, onSubcategoryChange]
  )

  const handleSubcategoryPress = useCallback(
    (slug: string | undefined) => {
      onSubcategoryChange(slug)
    },
    [onSubcategoryChange]
  )

  return (
    <View style={styles.container}>
      {/* Categories - horizontal scroll */}
      <ScrollView horizontal showsHorizontalScrollIndicator={false}>
        <View style={styles.chipRow}>
          <Pressable
            style={[styles.chip, !selectedCategory && styles.chipActive]}
            onPress={() => handleCategoryPress(undefined)}
          >
            <Text style={[styles.chipText, !selectedCategory && styles.chipTextActive]}>
              Mind
            </Text>
          </Pressable>
          {(categories || []).map((cat) => (
            <Pressable
              key={cat.id}
              style={[styles.chip, selectedCategory === cat.slug && styles.chipActive]}
              onPress={() => handleCategoryPress(cat.slug)}
            >
              <Text
                style={[
                  styles.chipText,
                  selectedCategory === cat.slug && styles.chipTextActive,
                ]}
              >
                {cat.name}
              </Text>
            </Pressable>
          ))}
        </View>
      </ScrollView>

      {/* Subcategories */}
      {selectedCategory && (
        <View style={styles.subcategorySection}>
          {subcategoriesLoading ? (
            <ActivityIndicator
              size="small"
              color={Colors.primary.DEFAULT}
              style={styles.loader}
            />
          ) : (
            <ScrollView horizontal showsHorizontalScrollIndicator={false}>
              <View style={styles.chipRow}>
                <Pressable
                  style={[
                    styles.subChip,
                    !selectedSubcategory && styles.subChipActive,
                  ]}
                  onPress={() => handleSubcategoryPress(undefined)}
                >
                  <Text
                    style={[
                      styles.subChipText,
                      !selectedSubcategory && styles.subChipTextActive,
                    ]}
                  >
                    Mind
                  </Text>
                </Pressable>
                {((subcategories as Subcategory[]) || []).map((sub) => (
                  <Pressable
                    key={sub.id}
                    style={[
                      styles.subChip,
                      selectedSubcategory === sub.slug && styles.subChipActive,
                    ]}
                    onPress={() => handleSubcategoryPress(sub.slug)}
                  >
                    <Text
                      style={[
                        styles.subChipText,
                        selectedSubcategory === sub.slug && styles.subChipTextActive,
                      ]}
                    >
                      {sub.name}
                    </Text>
                  </Pressable>
                ))}
              </View>
            </ScrollView>
          )}
        </View>
      )}
    </View>
  )
}

const styles = StyleSheet.create({
  container: {
    gap: 10,
  },
  chipRow: {
    flexDirection: 'row',
    gap: 8,
  },
  chip: {
    paddingHorizontal: 16,
    paddingVertical: 8,
    borderRadius: 20,
    backgroundColor: Colors.gray[100],
  },
  chipActive: {
    backgroundColor: Colors.primary.DEFAULT,
  },
  chipText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.gray[600],
  },
  chipTextActive: {
    color: Colors.white,
  },
  subcategorySection: {
    marginTop: 2,
  },
  subChip: {
    paddingHorizontal: 14,
    paddingVertical: 6,
    borderRadius: 16,
    backgroundColor: Colors.gray[50],
    borderWidth: 1,
    borderColor: Colors.gray[200],
  },
  subChipActive: {
    backgroundColor: Colors.primary[50],
    borderColor: Colors.primary[300],
  },
  subChipText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 13,
    color: Colors.gray[500],
  },
  subChipTextActive: {
    fontFamily: 'Outfit_500Medium',
    color: Colors.primary[700],
  },
  loader: {
    paddingVertical: 8,
  },
})
