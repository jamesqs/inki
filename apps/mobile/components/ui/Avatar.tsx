import { View, Text, StyleSheet } from 'react-native'
import { Image } from 'expo-image'
import { Colors } from '@/constants/colors'

interface AvatarProps {
  uri?: string | null
  name?: string
  size?: number
}

function getInitials(name: string): string {
  return name
    .split(' ')
    .map((p) => p[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
}

export default function Avatar({ uri, name = '?', size = 40 }: AvatarProps) {
  const borderRadius = size / 2

  if (uri) {
    return (
      <Image
        source={{ uri }}
        style={[styles.image, { width: size, height: size, borderRadius }]}
        contentFit="cover"
        transition={200}
      />
    )
  }

  return (
    <View style={[styles.fallback, { width: size, height: size, borderRadius }]}>
      <Text style={[styles.initials, { fontSize: size * 0.4 }]}>{getInitials(name)}</Text>
    </View>
  )
}

const styles = StyleSheet.create({
  image: {
    backgroundColor: Colors.gray[200],
  },
  fallback: {
    backgroundColor: Colors.primary[200],
    alignItems: 'center',
    justifyContent: 'center',
  },
  initials: {
    fontFamily: 'Outfit_600SemiBold',
    color: Colors.primary[800],
  },
})
