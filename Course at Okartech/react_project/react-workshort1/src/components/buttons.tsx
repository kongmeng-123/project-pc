
import { useShowData } from '../context/showData'
import '../style/buttons.css'


function Buttons() {

    const {showData, setShowData} = useShowData()
    
    const btnValue: string[] = ["C", "^", "Del", "/", "7", "8", "9", "*", "4", "5", "6", "+", "1", "2", "3", "-", "0", "00", ".", "-"]
    
    const showNumber = showData[0] != "0" ? showData : "";

    const calculate = (value:string) => {
        switch (value) {
            case "C":
                setShowData("0")
                break
            case "Del":
                const dataLen = showNumber.length
                
                setShowData(showNumber.slice(0, dataLen-1))
                break
            default:
                setShowData(showNumber + value)
            
        }
    }


    return (
        
        <div className='buttons'>
            {
                btnValue.map(btnV => (
                    <button value={btnV} onClick={() => calculate(btnV) } >{ btnV}</button>
                ))
            }
           
        </div>
    )
}

export default Buttons