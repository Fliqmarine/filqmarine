<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">
            CATEGORY
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CONTACT CODE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            NAME
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            STATION CODE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            EMAIL
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TELEPHONE NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            COUNTRY
        </th>

    </tr>
    </thead>

    <tbody>
    @foreach($contacts as $contact)
        <tr>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($contact->groupName)->name }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($contact)->unique_id }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($contact)->name }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($contact)->station_code }}</td>
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($contact)->email }}</td>--}}
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                    <a href="mailto:{{ optional($contact)->email }}">{{ optional($contact)->email }}</a>
                </td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($contact)->telephone_no }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($contact)->country }}</td>
        </tr>
    @endforeach
    </tbody>

</table>
