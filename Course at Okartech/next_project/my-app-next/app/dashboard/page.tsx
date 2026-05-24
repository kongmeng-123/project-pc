import ButtonProps from '@/component/ButtonProps'
import CardDemo from '@/component/card'
import LikeButton from '@/component/OnClick_pattern'
import { Button } from '@/components/ui/button'
import React from 'react'

const page = () => {
  const user = [
    {
      id: 1,
      name: "kongmeng",
      email: "kongmeng@email.com"
    },
    {
      id: 2,
      name: "kong",
      email: "kong1234@email.com"
    }
  ]
  return (
    <div>
      <h1>this is dashboard</h1>
      <ButtonProps label="save" color="red" size="lg" disabled={true} />
      <ButtonProps label='submit' color="green" users={user} />
      <LikeButton></LikeButton>
    </div>
  )
}

export default page


