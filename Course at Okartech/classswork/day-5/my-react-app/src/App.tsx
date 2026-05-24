
import './App.css'
import Child from './components/context'
import Counter from './components/count'
import UseCallbackExample from './components/useCallback'
import UseCallbackExample1 from './components/useCallback1'
import UseEffectExample from './components/useEffect'
import UseMemoExample from './components/useMemo'
import UseMemoExample1 from './components/useMemo1'
import FocusInput from './components/useRefExample'
import ThemeContext from './context/themContext'




function App() {
 

  return (
    <ThemeContext.Provider value="">
      
      <Counter />
      <UseEffectExample></UseEffectExample>
      <Child></Child>
      <FocusInput></FocusInput>
      <UseCallbackExample></UseCallbackExample>
      <UseCallbackExample1></UseCallbackExample1>
      <UseMemoExample></UseMemoExample>
      <UseMemoExample1></UseMemoExample1>
    </ThemeContext.Provider>
  )
}



export default App
