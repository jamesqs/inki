import type { Media } from './useBlog'

export interface MediaUploadOptions {
  collection?: string
  onProgress?: (progress: number) => void
}

export const useMedia = () => {
  const { api } = useApi()

  /**
   * Upload a single file to the media endpoint
   */
  const uploadFile = async (file: File, options: MediaUploadOptions = {}): Promise<Media> => {
    const formData = new FormData()
    formData.append('file', file)
    formData.append('collection', options.collection || 'blog_images')
    formData.append('mediable_type', 'BlogPost') // Always BlogPost for blog images

    try {
      const response = await api<{ success: boolean; message: string; data: Record<string, unknown> }>(
        '/media/upload',
        {
          method: 'POST',
          body: formData,
        },
      )

      // Map the API response to our Media interface
      const mediaData = response.data
      return {
        id: mediaData.id,
        file_name: mediaData.file_name || mediaData.name,
        file_path: mediaData.url || mediaData.path, // Use 'url' field for full URL
        file_size: mediaData.size,
        mime_type: mediaData.mime_type,
        disk: mediaData.disk,
        mediable_type: mediaData.mediable_type,
        mediable_id: mediaData.mediable_id,
        created_at: mediaData.created_at,
        updated_at: mediaData.updated_at,
      } as Media
    } catch (error) {
      console.error('Media upload error:', error)
      throw error
    }
  }

  /**
   * Upload multiple files
   */
  const uploadFiles = async (files: File[], options: MediaUploadOptions = {}): Promise<Media[]> => {
    const uploadPromises = files.map((file) => uploadFile(file, options))
    return Promise.all(uploadPromises)
  }

  /**
   * Attach media to a blog post
   */
  const attachMediaToBlogPost = async (blogPostId: number, mediaIds: number[]): Promise<unknown> => {
    try {
      const response = await api(`/blog/${blogPostId}/media`, {
        method: 'POST',
        body: {
          media_ids: mediaIds,
        },
      })
      return response
    } catch (error) {
      console.error('Media attach error:', error)
      throw error
    }
  }

  /**
   * Detach media from a blog post
   */
  const detachMediaFromBlogPost = async (blogPostId: number, mediaIds: number[]): Promise<unknown> => {
    try {
      const response = await api(`/blog/${blogPostId}/media`, {
        method: 'DELETE',
        body: {
          media_ids: mediaIds,
        },
      })
      return response
    } catch (error) {
      console.error('Media detach error:', error)
      throw error
    }
  }

  /**
   * Delete a media file
   */
  const deleteMedia = async (mediaId: number): Promise<void> => {
    try {
      await api(`/media/${mediaId}`, {
        method: 'DELETE',
      })
    } catch (error) {
      console.error('Media delete error:', error)
      throw error
    }
  }

  /**
   * Get full URL for a media file
   */
  const getMediaUrl = (media: Media): string => {
    // The API returns full URL in file_path (which we mapped from 'url')
    // If it already contains full URL, return it
    if (media.file_path && media.file_path.startsWith('http')) {
      return media.file_path
    }

    // Fallback: construct URL with storageBaseUrl from runtime config
    const config = useRuntimeConfig()
    return `${config.public.storageBaseUrl}/storage/${media.file_path}`
  }

  /**
   * Check if a file is an image
   */
  const isImage = (file: File | Media): boolean => {
    const mimeType = file instanceof File ? file.type : file.mime_type
    return mimeType.startsWith('image/')
  }

  /**
   * Validate file size (default max: 10MB)
   */
  const validateFileSize = (file: File, maxSizeMB: number = 10): boolean => {
    const maxSizeBytes = maxSizeMB * 1024 * 1024
    return file.size <= maxSizeBytes
  }

  /**
   * Validate file type
   */
  const validateFileType = (file: File, allowedTypes: string[]): boolean => {
    return allowedTypes.some((type) => {
      if (type.endsWith('/*')) {
        const category = type.split('/')[0]
        return file.type.startsWith(`${category}/`)
      }
      return file.type === type
    })
  }

  return {
    uploadFile,
    uploadFiles,
    attachMediaToBlogPost,
    detachMediaFromBlogPost,
    deleteMedia,
    getMediaUrl,
    isImage,
    validateFileSize,
    validateFileType,
  }
}
