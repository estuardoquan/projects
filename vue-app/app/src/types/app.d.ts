interface FileAttributes {
	path: string;
}

interface NDSAttributes {
	name: string;
	description: string;
	slug?: string;
}

interface OrderDetailAttributes {
	quantity: number;
}

interface PlusAttributes {
	price: number;
	stock: number;
	sku: string;
	slug: string;
}

interface ProductAttributes {
	description: string;
	multiplier: number;
	name: string;
	default_file: string;
	slug: string;
}

interface ProductVariantAttributes {
	key: string;
	value: string;
	order: number;
	default: boolean;
}

interface UserAttributes {
	name: string;
	email: string;
}

type CategoryAttributes = NDSAttributes;
type DepartmentAttributes = NDSAttributes;
type SubcategoryAttributes = NDSAttributes;

type CategoryRelationships = {
	department: JsonApi.DataRelationshipsToOne;
	products: JsonApi.DataRelationshipsToMany;
	subcategories: JsonApi.DataRelationshipsToMany;
};

type DepartmentRelationships = {
	categories: JsonApi.DataRelationshipsToMany;
	products: JsonApi.DataRelationshipsToMany;
};

type OrderDetailRelationships = {
	order: JsonApi.DataRelationshipsToOne;
	plus: JsonApi.DataRelationshipsToMany;
	product: JsonApi.DataRelationshipsToOne;
};

type OrderRelationshipss = {
	user: JsonApi.DataRelationshipsToOne;
	order_details?: JsonApi.DataRelationshipsToMany;
};

type ProductRelationships = {
	category: JsonApi.DataRelationshipsToOne;
	files: JsonApi.DataRelationshipsToMany;
	plus: JsonApi.DataRelationshipsToMany;
	variants: JsonApi.DataRelationshipsToMany;
	subcategory: JsonApi.DataRelationshipsToOne;
};

type ProductVariantsRelationships = {
	plus: JsonApi.DataRelationshipsToMany;
	product: JsonApi.DataRelationshipsToOne;
};

type SubcategoryRelationships = {
	category: JsonApi.DataRelationshipsToOne;
	products: JsonApi.DataRelationshipsToMany;
};

type UserRelationships = {
	orders: JsonApi.DataRelationshipsToMany;
};

type CategoryData = JsonApi.Data<CategoryAttributes, CategoryRelationships>;
type DepartmentData = JsonApi.Data<DepartmentAttributes, DepartmentRelationships>;
type FileData = JsonApi.Data<FileAttributes, null>;
type OrderDetailData = JsonApi.Data<OrderDetailAttributes, OrderDetailRelationships>;
type OrderData = JsonApi.Data<TDataAttributes<string>, OrderRelationships>;
type PlusData = JsonApi.Data<PlusAttributes, null>;
type ProductData = JsonApi.Data<ProductAttributes, ProductRelationships>;
type ProductVariantData = JsonApi.Data<ProductVariantAttributes, ProductVariantsRelationships>;
type SubcategoryData = JsonApi.Data<SubcategoryAttributes, SubcategoryRelationships>;
type UserData = JsonApi.Data<UserAttributes, UserRelationships>;

type CategoryIncludes = DepartmentData | ProductData | SubcategoryData;
type DepartmentIncludes = CategoryData | ProductData;
type OrderDetailIncludes = OrderData | PlusData | ProductData;
type OrderIncludes = OrderDetailData | UserData;
type ProductIncludes = CategoryData | FileData | PlusData | ProductVariantData | SubcategoryData;
type ProductVariantIncludes = PlusData | ProductData;
type SubcategoryIncludes = CategoryData | ProductData;
type UserIncludes = OrderData;

type CategoryResource = JsonApi.Response<JsonApi.Payload<CategoryData, CategoryIncludes[]>>;
type DepartmentResource = JsonApi.Response<JsonApi.Payload<DepartmentData, DepartmentIncludes[]>>;
type FileResource = JsonApi.Response<JsonApi.Payload<FileData, FileIncludes[]>>;
type OrderDetailResource = JsonApi.Response<
	JsonApi.Payload<OrderDetailData, OrderDetailIncludes[]>
>;
type OrderResource = JsonApi.Response<JsonApi.Payload<OrderData, OrderIncludes[]>>;
type PlusResource = JsonApi.Response<JsonApi.Payload<PlusData, null>>;
type ProductResource = JsonApi.Response<JsonApi.Payload<ProductData, ProductIncludes[]>>;
type ProductVariantResource = JsonApi.Response<
	JsonApi.Payload<ProductVariantData, ProductVariantIncludes[]>
>;
type SubcategoryResource = JsonApi.Response<
	JsonApi.Payload<SubcategoryData, SucategoryIncludes[]>
>;
type UserResource = JsonApi.Response<JsonApi.Payload<UserData, UserIncludes[]>>;

type CategoryCollection = JsonApi.Response<JsonApi.Payload<CategoryData[], CategoryIncludes[]>>;
type DepartmentCollection = JsonApi.Response<
	JsonApi.Payload<DepartmentData[], DepartmentIncludes[]>
>;
type FileCollection = JsonApi.Response<JsonApi.Payload<FileData[], FileIncludes[]>>;
type OrderDetailCollection = JsonApi.Response<
	JsonApi.Payload<OrderDetailData[], OrderDetailIncludes[]>
>;
type OrderCollection = JsonApi.Response<JsonApi.Payload<OrderData[], OrderIncludes[]>>;
type PlusCollection = JsonApi.Response<JsonApi.Payload<PlusData[], null>>;
type ProductCollection = JsonApi.Response<JsonApi.Payload<ProductData[], ProductIncludes[]>>;
type ProductVariantCollection = JsonApi.Response<
	JsonApi.Payload<ProductVariantData[], ProductVariantIncludes[]>
>;
type SubcategoryCollection = JsonApi.Response<
	JsonApi.Payload<SubcategoryData[], SubcategoryIncludes[]>
>;
type UserCollection = JsonApi.Response<JsonApi.Payload<UserData[], UserIncludes[]>>;
