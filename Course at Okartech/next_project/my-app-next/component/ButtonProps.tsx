
interface ButtonProps {
  label: string
  color?: string      // optional
  size?: "sm" | "md" | "lg"   // Union type
  disabled?: boolean
  users?: User[]
    
}

interface User {
    id: number
    name: string
    email: string
}

function ButtonProps({
  label,
  color = "blue",       // default value
  size = "md",         // default value
  disabled = false,
  users = []  // default value
}: ButtonProps) {
    return (
      <div>
             <button
                style={{ background: color }}
                className={`btn btn-{size} h-10 w-20 rounded-lg`}
                    disabled={disabled}
                    type="button"
                    
                >
                {label}
            </button>
            <div className="px-4">
                {users.length > 0 && users.map(user => {
                    return <div key={user.id} className=""> 
                        <p>{`${user.id}. ${user.name}`}</p>
                        <p className="px-4">{user.email}</p>

                    </div>
                })}
            </div>
      </div>
   
  )
}

export default ButtonProps