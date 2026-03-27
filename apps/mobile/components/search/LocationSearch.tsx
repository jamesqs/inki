import { useState, useEffect, useRef, useCallback } from 'react'
import {
  View,
  Text,
  TextInput,
  Pressable,
  StyleSheet,
  ActivityIndicator,
} from 'react-native'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useLocationSearch } from '@/hooks/api/useLocations'
import type { Location } from '@inki/types'

interface LocationSearchProps {
  selectedLocations: string[]
  onLocationsChange: (locations: string[]) => void
}

export default function LocationSearch({
  selectedLocations,
  onLocationsChange,
}: LocationSearchProps) {
  const [query, setQuery] = useState('')
  const [debouncedQuery, setDebouncedQuery] = useState('')
  const [isDropdownOpen, setIsDropdownOpen] = useState(false)
  const debounceTimerRef = useRef<ReturnType<typeof setTimeout> | null>(null)

  const { data: results, isLoading } = useLocationSearch(debouncedQuery)

  useEffect(() => {
    if (debounceTimerRef.current) {
      clearTimeout(debounceTimerRef.current)
    }

    debounceTimerRef.current = setTimeout(() => {
      setDebouncedQuery(query)
    }, 300)

    return () => {
      if (debounceTimerRef.current) {
        clearTimeout(debounceTimerRef.current)
      }
    }
  }, [query])

  const handleQueryChange = useCallback((text: string) => {
    setQuery(text)
    setIsDropdownOpen(text.length >= 2)
  }, [])

  const handleSelectLocation = useCallback(
    (location: Location) => {
      if (!selectedLocations.includes(location.name)) {
        onLocationsChange([...selectedLocations, location.name])
      }
      setQuery('')
      setDebouncedQuery('')
      setIsDropdownOpen(false)
    },
    [selectedLocations, onLocationsChange]
  )

  const handleRemoveLocation = useCallback(
    (locationName: string) => {
      onLocationsChange(selectedLocations.filter((l) => l !== locationName))
    },
    [selectedLocations, onLocationsChange]
  )

  const filteredResults = (results || []).filter(
    (loc) => !selectedLocations.includes(loc.name)
  )

  return (
    <View style={styles.container}>
      {/* Search input */}
      <View style={styles.inputContainer}>
        <Ionicons
          name="search-outline"
          size={18}
          color={Colors.gray[400]}
          style={styles.searchIcon}
        />
        <TextInput
          style={styles.input}
          value={query}
          onChangeText={handleQueryChange}
          placeholder="Település keresése..."
          placeholderTextColor={Colors.gray[400]}
          onBlur={() => {
            // Delay closing so tap on result can register
            setTimeout(() => setIsDropdownOpen(false), 200)
          }}
          onFocus={() => {
            if (query.length >= 2) setIsDropdownOpen(true)
          }}
        />
        {query.length > 0 && (
          <Pressable
            onPress={() => {
              setQuery('')
              setDebouncedQuery('')
              setIsDropdownOpen(false)
            }}
            hitSlop={8}
          >
            <Ionicons name="close-circle" size={18} color={Colors.gray[400]} />
          </Pressable>
        )}
      </View>

      {/* Selected location chips */}
      {selectedLocations.length > 0 && (
        <View style={styles.chipContainer}>
          {selectedLocations.map((name) => (
            <View key={name} style={styles.chip}>
              <Ionicons name="location" size={14} color={Colors.primary.DEFAULT} />
              <Text style={styles.chipText}>{name}</Text>
              <Pressable onPress={() => handleRemoveLocation(name)} hitSlop={6}>
                <Ionicons name="close" size={14} color={Colors.gray[500]} />
              </Pressable>
            </View>
          ))}
        </View>
      )}

      {/* Dropdown results */}
      {isDropdownOpen && (
        <View style={styles.dropdown}>
          {isLoading && (
            <View style={styles.loadingRow}>
              <ActivityIndicator size="small" color={Colors.primary.DEFAULT} />
            </View>
          )}
          {!isLoading && filteredResults.length === 0 && debouncedQuery.length >= 2 && (
            <View style={styles.emptyRow}>
              <Text style={styles.emptyText}>Nincs talalat</Text>
            </View>
          )}
          {filteredResults.map((location) => (
            <Pressable
              key={location.id}
              style={styles.resultRow}
              onPress={() => handleSelectLocation(location)}
            >
              <Ionicons name="location-outline" size={16} color={Colors.gray[500]} />
              <Text style={styles.resultText}>{location.name}</Text>
              {location.county?.name && (
                <Text style={styles.countyText}>{location.county.name}</Text>
              )}
            </Pressable>
          ))}
        </View>
      )}
    </View>
  )
}

const styles = StyleSheet.create({
  container: {
    gap: 8,
  },
  inputContainer: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: Colors.white,
    borderWidth: 1,
    borderColor: Colors.gray[300],
    borderRadius: 12,
    paddingHorizontal: 12,
  },
  searchIcon: {
    marginRight: 8,
  },
  input: {
    flex: 1,
    fontFamily: 'Outfit_400Regular',
    fontSize: 15,
    color: Colors.gray[900],
    paddingVertical: 11,
  },
  chipContainer: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 6,
  },
  chip: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 5,
    backgroundColor: Colors.primary[50],
    borderWidth: 1,
    borderColor: Colors.primary[200],
    borderRadius: 16,
    paddingHorizontal: 10,
    paddingVertical: 5,
  },
  chipText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 13,
    color: Colors.primary[700],
  },
  dropdown: {
    backgroundColor: Colors.white,
    borderWidth: 1,
    borderColor: Colors.gray[200],
    borderRadius: 12,
    maxHeight: 200,
    overflow: 'hidden',
  },
  loadingRow: {
    paddingVertical: 16,
    alignItems: 'center',
  },
  emptyRow: {
    paddingVertical: 14,
    alignItems: 'center',
  },
  emptyText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[400],
  },
  resultRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    paddingHorizontal: 14,
    paddingVertical: 11,
    borderBottomWidth: 1,
    borderBottomColor: Colors.gray[100],
  },
  resultText: {
    flex: 1,
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.gray[800],
  },
  countyText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 12,
    color: Colors.gray[400],
  },
})
