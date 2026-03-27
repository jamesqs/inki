import { View, ActivityIndicator, StyleSheet } from 'react-native'
import { Colors } from '@/constants/colors'

interface LoadingSpinnerProps {
  size?: 'small' | 'large'
  fullScreen?: boolean
}

export default function LoadingSpinner({ size = 'large', fullScreen = false }: LoadingSpinnerProps) {
  return (
    <View style={[styles.container, fullScreen && styles.fullScreen]}>
      <ActivityIndicator size={size} color={Colors.primary.DEFAULT} />
    </View>
  )
}

const styles = StyleSheet.create({
  container: {
    padding: 20,
    alignItems: 'center',
    justifyContent: 'center',
  },
  fullScreen: {
    flex: 1,
  },
})
