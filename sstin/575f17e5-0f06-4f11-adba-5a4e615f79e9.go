package main

import (
	"html/template"
	"bufio"
	"os"
)

// Fixed, trusted template. The untrusted input is treated as DATA, not
// as the template source, preventing server-side template injection.
var tmpl = template.Must(template.New("").Parse("{{.Input}}"))

func main(){
	reader := bufio.NewReader(os.Stdin)
	text, _ := reader.ReadString('\n')
	tmpl.Execute(os.Stdout, struct{ Input string }{text})
}
