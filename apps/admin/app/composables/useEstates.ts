import type { EstateApiResponse } from '~/types/estate'

export const useEstates = () => {
  const { api } = useApi()

  const fetchEstates = async (page: number = 1): Promise<EstateApiResponse> => {
    try {
      const response = await api<EstateApiResponse>('/estates', {
        query: { page },
      })
      return response
    } catch (error) {
      console.error('Error fetching estates:', error)
      throw error
    }
  }

  const fetchEstate = async (id: number | string) => {
    try {
      const response = await api(`/estates/${id}`)
      return response
    } catch (error) {
      console.error('Error fetching estate:', error)
      throw error
    }
  }

  return {
    fetchEstates,
    fetchEstate,
  }
}
