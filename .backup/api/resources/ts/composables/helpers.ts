export const currencyFormatter = new Intl.NumberFormat('en-US', {
	style: 'currency',
	currency: 'GTQ',
	minimumFractionDigits: 2,
});

// export const formatCardNumber = (value: string): string => {
// 	const a = [];
// 	const v = value.replace(/\D/g, '');
// 	for (let i = 0; i < v.length; i += 4) {
// 		a.push(v.slice(i, i + 4));
// 	}
// 	return a.join(' ');
// };

export const formatCardNumber = (value: string, safe: boolean = false): string => {
	const a = [];
	const v = value.replace(/[^\d\*]/g, '');
	for (let i = 0; i < v.length; i += 4) {
		let s = v.slice(i, i + 4);

		if (safe && i >= 4 && i <= 8) s = s.replace(/\d/g, '*');

		a.push(s);
	}
	console.log(a.join(' '));

	return a.join(' ');
};
