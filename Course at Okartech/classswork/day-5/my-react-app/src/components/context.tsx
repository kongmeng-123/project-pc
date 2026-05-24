import { createContext, useContext } from "react"

const ThemeContext = createContext("green")


function Child() {

    const theme = useContext(ThemeContext)

    return <h1>Theme: {theme}</h1>

}
  
export default Child