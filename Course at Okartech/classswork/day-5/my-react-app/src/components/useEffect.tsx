import { useState, useEffect } from "react"

function UseEffectExample() {
  const [count, setCount] = useState(0)

  useEffect(() => {
    console.log("Count changed:", count)
  }, [count])

  return (
    <button onClick={() => setCount(count + 1)}>
      Click {count}
    </button> 
  )
}

export default UseEffectExample
