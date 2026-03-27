import { useState } from 'react'
import { View, Text, FlatList, Pressable, StyleSheet, KeyboardAvoidingView, Platform } from 'react-native'
import { useLocalSearchParams, router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useAuthStore } from '@/stores/auth'
import Input from '@/components/ui/Input'
import LoadingSpinner from '@/components/common/LoadingSpinner'

// Placeholder - a full chat implementation would use useConversationMessages + useSendMessage
export default function MessageThreadScreen() {
  const { id } = useLocalSearchParams<{ id: string }>()
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const user = useAuthStore((s) => s.user)
  const [message, setMessage] = useState('')

  // TODO: Hook up to real API
  const messages: any[] = []

  const handleSend = () => {
    if (!message.trim()) return
    // TODO: Call useSendMessage mutation
    setMessage('')
  }

  return (
    <KeyboardAvoidingView
      style={[styles.container, { paddingTop: insets.top }]}
      behavior={Platform.OS === 'ios' ? 'padding' : undefined}
      keyboardVerticalOffset={0}
    >
      {/* Header */}
      <View style={styles.header}>
        <Pressable onPress={() => router.back()} style={styles.backButton}>
          <Ionicons name="arrow-back" size={24} color={Colors.gray[800]} />
        </Pressable>
        <Text style={styles.title}>Beszelgetes</Text>
      </View>

      {/* Messages */}
      <FlatList
        data={messages}
        keyExtractor={(item: any) => String(item.id)}
        contentContainerStyle={styles.messagesList}
        inverted
        renderItem={({ item }: { item: any }) => {
          const isOwn = item.sender_id === user?.id
          return (
            <View style={[styles.messageBubble, isOwn ? styles.ownBubble : styles.otherBubble]}>
              <Text style={[styles.messageText, isOwn && styles.ownMessageText]}>
                {item.message}
              </Text>
            </View>
          )
        }}
        ListEmptyComponent={
          <View style={styles.emptyChat}>
            <Text style={styles.emptyChatText}>Kezdd el a beszelgetest!</Text>
          </View>
        }
      />

      {/* Input */}
      <View style={[styles.inputBar, { paddingBottom: insets.bottom || 12 }]}>
        <Input
          placeholder={t('messages.placeholder')}
          value={message}
          onChangeText={setMessage}
          containerStyle={styles.inputContainer}
          returnKeyType="send"
          onSubmitEditing={handleSend}
        />
        <Pressable onPress={handleSend} style={styles.sendButton}>
          <Ionicons name="send" size={22} color={Colors.white} />
        </Pressable>
      </View>
    </KeyboardAvoidingView>
  )
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    paddingHorizontal: 16,
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: Colors.gray[100],
  },
  backButton: {
    padding: 4,
  },
  title: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 18,
    color: Colors.gray[900],
  },
  messagesList: {
    padding: 16,
    gap: 8,
  },
  messageBubble: {
    maxWidth: '75%',
    padding: 12,
    borderRadius: 16,
  },
  ownBubble: {
    alignSelf: 'flex-end',
    backgroundColor: Colors.primary.DEFAULT,
    borderBottomRightRadius: 4,
  },
  otherBubble: {
    alignSelf: 'flex-start',
    backgroundColor: Colors.gray[100],
    borderBottomLeftRadius: 4,
  },
  messageText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 15,
    color: Colors.gray[800],
  },
  ownMessageText: {
    color: Colors.white,
  },
  emptyChat: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    padding: 40,
  },
  emptyChatText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[400],
  },
  inputBar: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    paddingHorizontal: 16,
    paddingTop: 12,
    borderTopWidth: 1,
    borderTopColor: Colors.gray[100],
  },
  inputContainer: {
    flex: 1,
  },
  sendButton: {
    width: 44,
    height: 44,
    borderRadius: 22,
    backgroundColor: Colors.primary.DEFAULT,
    alignItems: 'center',
    justifyContent: 'center',
  },
})
